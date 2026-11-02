<?php

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use App\Services\Cart\CheckoutQuote;
use App\Services\Cart\SessionCart;
use App\Services\Orders\CheckoutService;
use App\Services\Orders\OrderStatusService;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Cookie\CookieValuePrefix;
use Illuminate\Http\Request;
use Illuminate\Session\ArraySessionHandler;
use Illuminate\Session\Store;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Tests\Support\TestDatabaseGuard;

// Standalone, test-only process. Never accepts a database name or credentials as arguments.
$root = dirname(__DIR__, 2);
require $root.'/vendor/autoload.php';
$path = realpath($argv[1] ?? '');
$base = realpath($root.'/.local/phase4-race');
if (! $base || ! $path || ! str_starts_with($path, $base.DIRECTORY_SEPARATOR) || ! str_ends_with($path, '-job.json')) {
    fwrite(STDERR, 'Invalid scoped race job.');
    exit(2);
}
$dir = dirname($path);
$job = json_decode(file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
$owned = json_decode(file_get_contents($dir.'/owner.json'), true, flags: JSON_THROW_ON_ERROR);
if (($job['token'] ?? null) !== basename($dir) || $owned['token'] !== basename($dir) || ! preg_match('/^[a-z]+$/D', $job['name'] ?? '')) {
    fwrite(STDERR, 'Race ownership validation failed.');
    exit(2);
}
foreach (['APP_ENV' => 'testing', 'DB_CONNECTION' => 'mysql', 'DB_DATABASE' => 'emobility_fyp_testing', 'DB_URL' => '', 'CACHE_STORE' => 'array', 'SESSION_DRIVER' => 'array', 'MAIL_MAILER' => 'array', 'QUEUE_CONNECTION' => 'sync'] as $key => $value) {
    putenv($key.'='.$value);
    $_SERVER[$key] = $_ENV[$key] = $value;
}
$app = require $root.'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
TestDatabaseGuard::assertSafe();
$name = $job['name'];
$trace = [];
$mark = function (string $event) use (&$trace, $dir, $name): void {
    $trace[$event] = microtime(true);
    file_put_contents($dir.'/'.$name.'-'.str_replace('_', '-', $event), sprintf('%.8F', $trace[$event]));
};
$wait = function (string $flag) use ($dir): void {
    $deadline = microtime(true) + 15;
    while (true) {
        clearstatcache(true, $dir.'/'.$flag);
        if (is_file($dir.'/'.$flag)) {
            return;
        }if (microtime(true) > $deadline) {
            throw new RuntimeException('Scoped worker barrier timed out.');
        }usleep(10000);
    }
};
$classify = static function (string $query): ?string {
    $sql = strtolower($query);
    if (str_contains($sql, 'from `products`') && str_contains($sql, 'for update')) {
        return 'product';
    }if (str_contains($sql, 'from `orders`') && str_contains($sql, 'for update')) {
        return 'order';
    }if (str_contains($sql, 'from `categories`') && (str_contains($sql, 'lock in share mode') || str_contains($sql, 'for share'))) {
        return 'category';
    }

    return null;
};
$attempts = [];
$locked = [];
$absent = false;
DB::connection()->beforeExecuting(function ($sql) use ($classify, $mark, &$attempts): void {
    $stage = $classify($sql);
    if ($stage && ! isset($attempts[$stage])) {
        $attempts[$stage] = true;
        $mark($stage.'_attempt');
    }
});
DB::listen(function ($event) use ($classify, $mark, $wait, $job, &$locked, &$absent): void {
    $sql = strtolower($event->sql);
    if ($job['mode'] === 'place' && $job['absent_barrier'] && ! $absent && str_contains($sql, 'from `orders`') && str_contains($sql, 'checkout_key') && ! str_contains($sql, 'for update')) {
        $absent = true;
        $mark('absent');
        $wait('read-go');
    }
    $stage = $classify($event->sql);
    if ($job['mode'] === 'session' && str_contains($sql, 'from `products`')) {
        $stage = 'session';
    }
    if ($stage && ! isset($locked[$stage])) {
        $locked[$stage] = true;
        $mark($stage.'_locked');
        if ($job['hold_stage'] === $stage) {
            $wait('hold-go');
            $mark('hold_released');
        }
    }
});
try {
    if ($job['mode'] === 'session') {
        if (! in_array($job['product_id'], $owned['products'], true)) {
            throw new RuntimeException('Unowned test product.');
        }
        config(['session.driver' => 'file', 'session.cookie' => 'phase4_race_session', 'session.files' => $dir.'/sessions', 'session.lock_path' => $dir.'/session-locks', 'session.block' => true, 'session.block_store' => 'file', 'session.block_wait_seconds' => $job['wait_seconds'] ?? 10, 'session.block_lock_seconds' => $job['lease_seconds'] ?? 120, 'cache.default' => 'file', 'cache.stores.file.path' => $dir.'/cache', 'cache.stores.file.lock_path' => $dir.'/locks']);
        $diagnostics = ['handler' => get_class($app->make('session')->driver()->getHandler()), 'cookie_name_matches' => $app->make('session')->driver()->getName() === 'phase4_race_session'];
        try {
            $raw = CookieValuePrefix::validate('phase4_race_session', $app->make('encrypter')->decrypt($job['cookie'], false), [$app->make('encrypter')->getKey()]);
            $diagnostics['cookie_valid'] = $raw !== null;
            $diagnostics['source_file_present'] = $raw !== null && is_file($dir.'/sessions/'.$raw);
        } catch (Throwable) {
            $raw = null;
            $diagnostics['cookie_valid'] = false;
        }
        $uri = ($job['checkout'] ?? false) ? '/checkout' : ($job['method'] === 'POST' ? '/cart/items/'.$job['product_id'] : '/cart');
        $parameters = ($job['checkout'] ?? false) ? $job['details'] + ['checkout_key' => $job['quote']['key'], 'acknowledgement' => '1'] : ['quantity' => $job['quantity']];
        $request = Request::create('http://127.0.0.1:8000'.$uri, $job['method'], $parameters, ['phase4_race_session' => $job['cookie']], [], ['HTTP_ACCEPT' => 'text/html', 'HTTP_REFERER' => 'http://127.0.0.1:8000/cart']);
        $mark('ready');
        if ($job['start_barrier']) {
            $wait('start-go');
        }$mark('session_attempt');
        $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
        $response = $kernel->handle($request);
        $kernel->terminate($request, $response);
        $diagnostics['same_session_id'] = $request->hasSession() && $raw !== null && $request->session()->getId() === $raw;
        $diagnostics['result_quantity'] = $request->hasSession() ? ($request->session()->get('cart_v1')['items'][$job['product_id']] ?? 0) : null;
        $result = ['kind' => 'http', 'http_status' => $response->getStatusCode(), 'retry_after' => $response->headers->get('Retry-After'), 'diagnostics' => $diagnostics];
    } else {
        if (! in_array($job['user_id'], $owned['users'], true)) {
            throw new RuntimeException('Unowned test actor.');
        }$user = User::findOrFail($job['user_id']);
        if ($job['mode'] === 'place') {
            $quote = CheckoutQuote::fromArray($job['quote']);
            foreach ($quote->lines as $line) {
                if (! in_array($line['product_id'], $owned['products'], true) || ! in_array($line['category_id'], $owned['categories'], true)) {
                    throw new RuntimeException('Unowned checkout line.');
                }
            }
            $store = new Store('race-cart', new ArraySessionHandler(120));
            $store->put('cart_v1', $job['cart']);
            $cart = new SessionCart($store);
            $mark('ready');
            if ($job['start_barrier']) {
                $wait('start-go');
            }
            $order = (new CheckoutService($cart))->place($user, $quote->key, $job['details'], $quote);
        } elseif ($job['mode'] === 'status') {
            $order = Order::whereKey($job['order_id'])->whereIn('user_id', $owned['users'])->firstOrFail();
            $mark('ready');
            if ($job['start_barrier']) {
                $wait('start-go');
            }
            $order = (new OrderStatusService)->transition($order, $user, OrderStatus::from($job['expected']), OrderStatus::from($job['target']));
        } else {
            throw new RuntimeException('Unknown worker mode.');
        }
        $result = ['kind' => 'ok', 'order_id' => $order->id, 'status' => $order->order_status->value];
    }
} catch (ValidationException $e) {
    $result = ['kind' => 'validation', 'fields' => array_keys($e->errors())];
} catch (HttpExceptionInterface $e) {
    $result = ['kind' => 'http', 'http_status' => $e->getStatusCode()];
} catch (Throwable $e) {
    $result = ['kind' => 'error', 'exception_class' => get_class($e)];
}
$mark('finished');
$result['trace'] = $trace;
file_put_contents($dir.'/'.$name.'-result.json', json_encode($result, JSON_THROW_ON_ERROR));
