<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DemoCatalogSeeder;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\UsesIsolatedDatabaseTransactions;
use Tests\TestCase;

class DemoCatalogSeederTest extends TestCase
{
    use UsesIsolatedDatabaseTransactions;

    public function test_seeding_is_create_only_and_preserves_admin_changes_and_archives(): void
    {
        Storage::fake('catalog');
        $user = User::factory()->create(['role' => 'admin']);
        $before = $user->getAttributes();
        $this->seed(DemoCatalogSeeder::class);
        $this->assertDatabaseCount('categories', 4);
        $this->assertDatabaseCount('products', 4);
        $product = Product::where('demo_key', 'bicycle-001')->firstOrFail();
        $this->assertSame('1200.00', $product->price);
        $this->assertSame(8, $product->stock_quantity);
        $this->assertTrue($product->is_demo);
        Storage::disk('catalog')->assertExists($product->main_image_path);
        $product->update(['name' => 'Edited by admin', 'slug' => 'edited-slug', 'sku' => 'EDITED-SKU', 'price' => '1250.10', 'is_active' => false]);
        $category = $product->category;
        $category->update(['name' => 'Edited category', 'slug' => 'edited-category']);
        $scooter = Product::where('demo_key', 'scooter-001')->firstOrFail();
        $this->assertSame(0, $scooter->stock_quantity);
        $scooter->delete();
        $filesBefore = Storage::disk('catalog')->allFiles();
        $this->seed(DemoCatalogSeeder::class);
        $this->assertDatabaseCount('categories', 4);
        $this->assertSame(4, Product::withTrashed()->count());
        $this->assertSame('1250.10', $product->fresh()->price);
        $this->assertSame('EDITED-SKU', $product->fresh()->sku);
        $this->assertFalse($product->fresh()->is_active);
        $this->assertSame('Edited category', $category->fresh()->name);
        $this->assertSoftDeleted($scooter);
        $this->assertSame($filesBefore, Storage::disk('catalog')->allFiles());
        $this->assertEquals($before, $user->fresh()->getAttributes());
        $this->assertDatabaseCount('users', 1);
    }

    public function test_conflicting_existing_category_or_sku_is_never_adopted_or_overwritten(): void
    {
        Storage::fake('catalog');
        $existing = Category::factory()->create(['slug' => 'electric-bicycle', 'name' => 'User-owned category']);
        $conflict = Product::factory()->create(['sku' => 'DEMO-BIKE-001', 'name' => 'User-owned product']);
        $this->seed(DemoCatalogSeeder::class);
        $this->assertNull($existing->fresh()->demo_key);
        $this->assertSame('User-owned category', $existing->fresh()->name);
        $this->assertNull($conflict->fresh()->demo_key);
        $this->assertSame('User-owned product', $conflict->fresh()->name);
        $this->assertFalse(Product::where('demo_key', 'bicycle-001')->exists());
        $this->assertFalse(Product::where('demo_key', 'bike-001')->exists());
        $this->assertDatabaseCount('users', 0);
    }
}
