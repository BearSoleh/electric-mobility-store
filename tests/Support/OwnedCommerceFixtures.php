<?php

namespace Tests\Support;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

final class OwnedCommerceFixtures
{
    public string $directory;

    private array $users = [];

    private array $products = [];

    private array $categories = [];

    public function __construct()
    {
        TestDatabaseGuard::assertSafe();
        if (User::count() || Category::count() || Product::withTrashed()->count() || Order::count() || OrderItem::count()) {
            throw new RuntimeException('Race fixtures require empty owned testing tables; never reset them.');
        }
        $this->directory = base_path('.local/phase4-race/'.Str::uuid());
        if (! mkdir($this->directory, 0777, true)) {
            throw new RuntimeException('Cannot create owned test directory.');
        }$this->sync();
    }

    private function sync(): void
    {
        file_put_contents($this->directory.'/owner.json', json_encode(['token' => basename($this->directory), 'users' => $this->users, 'products' => $this->products, 'categories' => $this->categories], JSON_THROW_ON_ERROR));
    }

    public function user(string $role = 'customer'): User
    {
        $u = User::factory()->create(['role' => $role]);
        $this->users[] = $u->id;
        $this->sync();

        return $u;
    }

    public function product(array $attributes = []): Product
    {
        $c = Category::factory()->create();
        $this->categories[] = $c->id;
        $this->sync();
        $p = Product::factory()->create(array_replace(['category_id' => $c->id, 'stock_quantity' => 1], $attributes));
        $this->products[] = $p->id;
        $this->sync();

        return $p;
    }

    public function cleanup(): void
    {
        TestDatabaseGuard::assertSafe();
        if (User::whereNotIn('id', $this->users)->exists() || Category::whereNotIn('id', $this->categories)->exists() || Product::withTrashed()->whereNotIn('id', $this->products)->exists() || Order::whereNotIn('user_id', $this->users)->exists()) {
            throw new RuntimeException('Unknown test data; scoped cleanup refused.');
        }
        $orders = Order::whereIn('user_id', $this->users)->pluck('id')->all();
        if (OrderItem::whereNotIn('order_id', $orders)->exists()) {
            throw new RuntimeException('Unknown order items; cleanup refused.');
        }
        DB::transaction(function () use ($orders): void {
            OrderItem::whereIn('order_id', $orders)->delete();
            Order::whereIn('id', $orders)->delete();
            Product::withTrashed()->whereIn('id', $this->products)->forceDelete();
            Category::whereIn('id', $this->categories)->delete();
            User::whereIn('id', $this->users)->delete();
        });
        $base = realpath(base_path('.local/phase4-race'));
        $resolved = realpath($this->directory);
        if (! $base || ! $resolved || ! str_starts_with($resolved, $base.DIRECTORY_SEPARATOR) || ! Str::isUuid(basename($resolved))) {
            throw new RuntimeException('Invalid owned cleanup path');
        }
        (new Filesystem)->deleteDirectory($resolved);
    }
}
