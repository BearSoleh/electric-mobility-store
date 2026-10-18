<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\QueryException;
use Tests\Concerns\UsesIsolatedDatabaseTransactions;
use Tests\TestCase;

class CatalogModelTest extends TestCase
{
    use UsesIsolatedDatabaseTransactions;

    public function test_public_visibility_requires_active_product_and_category_but_allows_zero_stock(): void
    {
        $visible = Product::factory()->create(['is_active' => true, 'stock_quantity' => 0]);
        Product::factory()->create(['is_active' => false]);
        Product::factory()->create(['is_active' => true, 'category_id' => Category::factory()->create(['is_active' => false])]);
        $archived = Product::factory()->create(['is_active' => true]);
        $archived->delete();
        $this->assertSame([$visible->id], Product::visible()->pluck('id')->all());
        $this->assertSame('1200.05', Product::factory()->create(['price' => '1200.05'])->price);
    }

    public function test_category_deletion_is_restricted_even_for_archived_children(): void
    {
        $product = Product::factory()->create();
        $product->delete();
        $this->expectException(QueryException::class);
        $product->category->delete();
    }

    public function test_duplicate_slugs_are_prevented_by_database(): void
    {
        Category::factory()->create(['slug' => 'unique-category']);
        $this->expectException(QueryException::class);
        Category::factory()->create(['slug' => 'unique-category']);
    }

    public function test_duplicate_skus_are_prevented_by_database(): void
    {
        Product::factory()->create(['sku' => 'SAME-SKU']);
        $this->expectException(QueryException::class);
        Product::factory()->create(['sku' => 'SAME-SKU']);
    }

    public function test_multiple_products_can_have_no_sku(): void
    {
        Product::factory()->count(2)->create(['sku' => null]);
        $this->assertSame(2, Product::whereNull('sku')->count());
    }
}
