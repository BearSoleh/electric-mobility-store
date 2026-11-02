<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Services\Cart\CheckoutReview;
use App\Services\Cart\SessionCart;
use Illuminate\Cookie\CookieValuePrefix;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Session\ArraySessionHandler;
use Illuminate\Session\FileSessionHandler;
use Illuminate\Session\Store;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;
use Tests\Concerns\BuildsCheckoutRequests;
use Tests\Support\OwnedCommerceFixtures;
use Tests\TestCase;

class CheckoutConcurrencyTest extends TestCase
{
    use BuildsCheckoutRequests;

    private ?OwnedCommerceFixtures $owned = null;

    private array $processes = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->owned = new OwnedCommerceFixtures;
    }

    protected function tearDown(): void
    {
        try {
            foreach (['start-go', 'read-go', 'hold-go'] as $flag) {
                if ($this->owned) {
                    touch($this->owned->directory.'/'.$flag);
                }
            }foreach ($this->processes as $process) {
                if ($process->isRunning()) {
                    $process->stop(1);
                }
            }while (DB::transactionLevel() > 0) {
                DB::rollBack();
            }$this->owned?->cleanup();
        } finally {
            parent::tearDown();
        }
    }

    private function jobFor(User $user, Product $product, int $qty = 1): array
    {
        $store = new Store('race-cart', new ArraySessionHandler(120));
        $cart = new SessionCart($store);
        $cart->add($product, $qty);
        $quote = (new CheckoutReview($store))->issue($user, $cart->snapshot());

        return ['mode' => 'place', 'user_id' => $user->id, 'cart' => $store->get('cart_v1'), 'quote' => $quote->toArray(), 'details' => $this->shippingDetails()];
    }

    private function start(string $name, array $job): Process
    {
        $job = array_replace(['name' => $name, 'token' => basename($this->owned->directory), 'start_barrier' => true, 'hold_stage' => null, 'absent_barrier' => false], $job);
        $path = $this->owned->directory.'/'.$name.'-job.json';
        file_put_contents($path, json_encode($job, JSON_THROW_ON_ERROR));
        $process = new Process([PHP_BINARY, base_path('tests/Support/CommerceConcurrencyWorker.php'), $path], base_path(), ['APP_ENV' => 'testing', 'DB_CONNECTION' => 'mysql', 'DB_DATABASE' => 'emobility_fyp_testing', 'DB_URL' => '', 'CACHE_STORE' => 'array', 'SESSION_DRIVER' => 'array']);
        $process->setTimeout(25);
        $process->start();
        $this->processes[] = $process;

        return $process;
    }

    private function flag(string $name): bool
    {
        clearstatcache();

        return is_file($this->owned->directory.'/'.$name);
    }

    private function waitFor(callable $condition): void
    {
        $deadline = microtime(true) + 15;
        while (! $condition()) {
            foreach ($this->processes as $process) {
                if (! $process->isRunning() && $process->getExitCode() !== 0) {
                    throw new \RuntimeException('Race worker exited: '.$process->getErrorOutput().$process->getOutput());
                }
            }
            foreach (['a', 'b'] as $worker) {
                $resultPath = $this->owned->directory.'/'.$worker.'-result.json';
                if (is_file($resultPath)) {
                    throw new \RuntimeException('Worker completed before expected barrier: '.file_get_contents($resultPath));
                }
            }
            if (microtime(true) > $deadline) {
                throw new \RuntimeException('Timed out awaiting scoped race barrier.');
            }usleep(10000);
        }
    }

    private function workerResult(string $name, Process $process): array
    {
        $process->wait();
        $this->assertSame(0, $process->getExitCode(), $process->getErrorOutput());
        $file = $this->owned->directory.'/'.$name.'-result.json';
        $this->assertFileExists($file);

        return json_decode(file_get_contents($file), true, flags: JSON_THROW_ON_ERROR);
    }

    private function evidence(string $scenario, array $data): void
    {
        file_put_contents(base_path('.local/logs/phase4-concurrency.jsonl'), json_encode(['scenario' => $scenario] + $data, JSON_THROW_ON_ERROR).PHP_EOL, FILE_APPEND);
    }

    private function pair(array $a, array $b, string $stage, bool $absent = false): array
    {
        $a = $this->start('a', $a + ['hold_stage' => $stage, 'absent_barrier' => $absent]);
        $b = $this->start('b', $b + ['hold_stage' => $stage, 'absent_barrier' => $absent]);
        $this->waitFor(fn () => $this->flag('a-ready') && $this->flag('b-ready'));
        touch($this->owned->directory.'/start-go');
        if ($absent) {
            $this->waitFor(fn () => $this->flag('a-absent') && $this->flag('b-absent'));
            touch($this->owned->directory.'/read-go');
        }
        $this->waitFor(fn () => $this->flag('a-'.$stage.'-locked') || $this->flag('b-'.$stage.'-locked'));
        $winner = $this->flag('a-'.$stage.'-locked') ? 'a' : 'b';
        $loser = $winner === 'a' ? 'b' : 'a';
        $this->waitFor(fn () => $this->flag($loser.'-'.$stage.'-attempt'));
        usleep(150000);
        $this->assertFalse($this->flag($loser.'-'.$stage.'-locked'), 'Second worker must wait behind the first row lock.');
        touch($this->owned->directory.'/hold-go');
        $results = ['a' => $this->workerResult('a', $a), 'b' => $this->workerResult('b', $b)];
        $this->assertLessThanOrEqual($results[$winner]['trace']['hold_released'], $results[$loser]['trace'][$stage.'_attempt']);
        $this->assertGreaterThanOrEqual($results[$winner]['trace']['hold_released'], $results[$loser]['trace'][$stage.'_locked']);
        $this->evidence($this->name(), ['overlap' => true, 'results' => $results]);

        return array_values($results);
    }

    public function test_last_unit_cannot_be_sold_twice_to_independent_customers(): void
    {
        $p = $this->owned->product();
        $a = $this->owned->user();
        $b = $this->owned->user();
        $results = $this->pair($this->jobFor($a, $p), $this->jobFor($b, $p), 'product', true);
        $this->assertSame(1, count(array_filter($results, fn ($r) => $r['kind'] === 'ok')));
        $this->assertSame(1, count(array_filter($results, fn ($r) => $r['kind'] === 'validation')));
        $this->assertSame(1, Order::count());
        $this->assertSame(0, $p->fresh()->stock_quantity);
    }

    public function test_same_checkout_key_returns_one_winner_after_both_initial_reads_were_empty(): void
    {
        $p = $this->owned->product();
        $user = $this->owned->user();
        $job = $this->jobFor($user, $p);
        $results = $this->pair($job, $job, 'product', true);
        $this->assertSame(['ok', 'ok'], array_column($results, 'kind'));
        $this->assertSame($results[0]['order_id'], $results[1]['order_id']);
        $this->assertSame(1, Order::count());
        $this->assertSame(0, $p->fresh()->stock_quantity);
    }

    private function cancellable(): array
    {
        $owner = $this->owned->user();
        $admin = $this->owned->user('admin');
        $p = $this->owned->product(['stock_quantity' => 3]);
        $order = Order::factory()->create(['user_id' => $owner->id, 'order_status' => 'confirmed']);
        OrderItem::factory()->create(['order_id' => $order->id, 'product_id' => $p->id, 'quantity' => 2]);

        return [$order, $admin, $p];
    }

    public function test_double_cancel_restores_stock_only_once_across_connections(): void
    {
        [$order,$admin,$p] = $this->cancellable();
        $job = ['mode' => 'status', 'user_id' => $admin->id, 'order_id' => $order->id, 'expected' => 'confirmed', 'target' => 'cancelled'];
        $r = $this->pair($job, $job, 'order');
        $this->assertSame(['ok', 'ok'], array_column($r, 'kind'));
        $this->assertSame(5, $p->fresh()->stock_quantity);
        $this->assertNotNull($order->fresh()->stock_restored_at);
    }

    public function test_cancel_racing_processing_has_one_consistent_winner(): void
    {
        [$order,$admin,$p] = $this->cancellable();
        $job = ['mode' => 'status', 'user_id' => $admin->id, 'order_id' => $order->id, 'expected' => 'confirmed'];
        $r = $this->pair($job + ['target' => 'cancelled'], $job + ['target' => 'processing'], 'order');
        $this->assertSame(1, count(array_filter($r, fn ($v) => $v['kind'] === 'ok')));
        $this->assertSame(1, count(array_filter($r, fn ($v) => $v['kind'] === 'validation')));
        $fresh = $order->fresh();
        $this->assertContains($fresh->order_status, [OrderStatus::Cancelled, OrderStatus::Processing]);
        $this->assertSame($fresh->order_status === OrderStatus::Cancelled ? 5 : 3, $p->fresh()->stock_quantity);
        $this->assertSame($fresh->order_status === OrderStatus::Cancelled, $fresh->stock_restored_at !== null);
    }

    public function test_waiting_checkout_rechecks_changed_price_with_current_locking_read(): void
    {
        $this->changeWhileWaiting(false);
    }

    public function test_waiting_checkout_rechecks_category_deactivation_with_current_locking_read(): void
    {
        $this->changeWhileWaiting(true);
    }

    private function changeWhileWaiting(bool $category): void
    {
        $p = $this->owned->product();
        $user = $this->owned->user();
        $job = $this->jobFor($user, $p);
        $stage = $category ? 'category' : 'product';
        DB::beginTransaction();
        if ($category) {
            $p->category->update(['is_active' => false]);
        } else {
            $p->update(['price' => '1500.00']);
        }
        $process = $this->start('a', $job + ['start_barrier' => false]);
        $this->waitFor(fn () => $this->flag('a-'.$stage.'-attempt'));
        usleep(150000);
        $this->assertFalse($this->flag('a-'.$stage.'-locked'));
        DB::commit();
        $r = $this->workerResult('a', $process);
        $this->assertSame('validation', $r['kind']);
        $this->assertSame(0, Order::count());
        $this->assertSame(1, $p->fresh()->stock_quantity);
        $this->evidence($this->name(), ['overlap' => true, 'result' => $r]);
    }

    private function sessionCookie(array $items, array $extra = []): array
    {
        $path = $this->owned->directory.'/sessions';
        if (! is_dir($path)) {
            mkdir($path);
        }$id = Str::random(40);
        $store = new Store('phase4_race_session', new FileSessionHandler(new Filesystem, $path, 120), $id, config('session.serialization', 'php'));
        $store->start();
        $store->put('cart_v1', ['nonce' => (string) Str::uuid(), 'version' => 1, 'items' => $items]);
        foreach ($extra as $key => $value) {
            $store->put($key, $value);
        }
        $store->save();
        $cookie = app('encrypter')->encrypt(CookieValuePrefix::create('phase4_race_session', app('encrypter')->getKey()).$id, false);

        return [$id, $cookie];
    }

    private function sessionQuantity(string $id, int $productId): int
    {
        $store = new Store('phase4_race_session', new FileSessionHandler(new Filesystem, $this->owned->directory.'/sessions', 120), $id, config('session.serialization', 'php'));
        $store->start();

        return $store->get('cart_v1')['items'][$productId] ?? 0;
    }

    public function test_web_get_and_add_share_file_session_lock_and_preserve_the_new_item(): void
    {
        $this->sessionPair('GET', false, false);
    }

    public function test_two_web_adds_preserve_both_updates_in_one_file_session(): void
    {
        $this->sessionPair('POST', false, false);
    }

    public function test_different_sessions_do_not_wait_for_each_other(): void
    {
        $this->sessionPair('GET', true, false);
    }

    public function test_actual_file_session_lock_timeout_returns_safe_503(): void
    {
        $this->sessionPair('GET', false, true);
    }

    public function test_checkout_waiting_beyond_old_lease_cannot_overwrite_a_concurrent_cart_add(): void
    {
        $p = $this->owned->product(['stock_quantity' => 5]);
        $user = $this->owned->user();
        $checkout = $this->jobFor($user, $p);
        [$id, $cookie] = $this->sessionCookie([$p->id => 1], ['cart_v1' => $checkout['cart'], 'checkout_quote_v1' => $checkout['quote'], auth()->getName() => $user->id]);
        DB::beginTransaction();
        DB::table('products')->where('id', $p->id)->lockForUpdate()->first();
        $base = ['mode' => 'session', 'product_id' => $p->id, 'quantity' => 1, 'method' => 'POST', 'cookie' => $cookie, 'start_barrier' => false, 'lease_seconds' => 2];
        $a = $this->start('a', $base + ['checkout' => true, 'details' => $checkout['details'], 'quote' => $checkout['quote']]);
        $this->waitFor(fn () => $this->flag('a-product-attempt'));
        $b = $this->start('b', $base);
        $this->waitFor(fn () => $this->flag('b-session-attempt'));
        usleep(2400000);
        $this->assertFalse($this->flag('b-result.json'), 'The second request must remain blocked even beyond the former lease.');
        DB::commit();
        $resultA = $this->workerResult('a', $a);
        $resultB = $this->workerResult('b', $b);
        $this->assertSame(303, $resultA['http_status']);
        $this->assertSame(302, $resultB['http_status']);
        $this->assertSame(1, Order::count());
        $this->assertSame(4, $p->fresh()->stock_quantity);
        $this->assertSame(1, $this->sessionQuantity($id, $p->id));
        $this->evidence($this->name(), ['overlap' => true, 'former_lease_seconds' => 2, 'blocked_seconds' => 2.4, 'a' => $resultA, 'b' => $resultB]);
    }

    public function test_session_lock_is_released_by_os_when_its_request_process_dies(): void
    {
        $p = $this->owned->product(['stock_quantity' => 5]);
        [$id, $cookie] = $this->sessionCookie([$p->id => 1]);
        $base = ['mode' => 'session', 'product_id' => $p->id, 'quantity' => 1, 'cookie' => $cookie, 'start_barrier' => false];
        $a = $this->start('a', $base + ['method' => 'GET', 'hold_stage' => 'session']);
        $this->waitFor(fn () => $this->flag('a-session-locked'));
        $a->stop(0.1);
        $b = $this->start('b', $base + ['method' => 'POST', 'wait_seconds' => 1]);
        $result = $this->workerResult('b', $b);
        $this->assertSame(302, $result['http_status']);
        $this->assertSame(2, $this->sessionQuantity($id, $p->id));
        $this->evidence($this->name(), ['result' => $result]);
    }

    private function sessionPair(string $firstMethod, bool $different, bool $timeout): void
    {
        $p = $this->owned->product(['stock_quantity' => 5]);
        [$id,$cookie] = $this->sessionCookie([$p->id => 1]);
        [$otherId,$otherCookie] = $different ? $this->sessionCookie([]) : [$id, $cookie];
        $base = ['mode' => 'session', 'product_id' => $p->id, 'quantity' => 1, 'start_barrier' => false];
        $a = $this->start('a', $base + ['method' => $firstMethod, 'cookie' => $cookie, 'hold_stage' => 'session']);
        $this->waitFor(fn () => $this->flag('a-session-locked'));
        $b = $this->start('b', $base + ['method' => 'POST', 'cookie' => $otherCookie, 'wait_seconds' => $timeout ? 1 : 10]);
        $this->waitFor(fn () => $this->flag('b-session-attempt'));
        if ($different || $timeout) {
            $resultB = $this->workerResult('b', $b);
            $this->assertSame($timeout ? 503 : 302, $resultB['http_status']);
            if ($timeout) {
                $this->assertSame('10', $resultB['retry_after']);
            }
        } else {
            usleep(150000);
            $this->assertFalse($this->flag('b-result.json'));
        }
        touch($this->owned->directory.'/hold-go');
        $resultA = $this->workerResult('a', $a);
        $resultB = $resultB ?? $this->workerResult('b', $b);
        $this->assertSame($firstMethod === 'GET' ? 200 : 302, $resultA['http_status']);
        if ($different) {
            $this->assertSame(1, $this->sessionQuantity($id, $p->id));
            $this->assertSame(1, $this->sessionQuantity($otherId, $p->id));
        } else {
            $this->assertSame($timeout ? 1 : ($firstMethod === 'GET' ? 2 : 3), $this->sessionQuantity($id, $p->id));
        }
        $this->evidence($this->name(), ['overlap' => true, 'a' => $resultA, 'b' => $resultB]);
    }
}
