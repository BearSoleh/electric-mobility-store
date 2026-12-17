<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\BuildsCatalogRequests;
use Tests\Concerns\UsesIsolatedDatabaseTransactions;
use Tests\TestCase;

class AdminProductTest extends TestCase
{
    use BuildsCatalogRequests, UsesIsolatedDatabaseTransactions;

    public function test_specifications_are_validated_and_shared_across_the_catalogue(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $payload = $this->productPayload([
            'motor_w' => '500', 'max_range_km' => '65.5',
            'battery_v' => '48', 'battery_ah' => '15.25', 'is_featured' => '0',
        ]);
        $this->post('/admin/products', $payload)->assertSessionHasNoErrors();
        $product = Product::where('sku', $payload['sku'])->firstOrFail();
        $this->get('/admin/products/'.$product->id.'/edit')->assertOk()->assertSee('name="battery_ah"', false);
        foreach (['/', '/shop', '/products/'.$product->slug, '/admin/products/'.$product->id] as $url) {
            $this->get($url)->assertOk()->assertSee('500W')->assertSee('65.5 km')->assertSee('48V 15.25Ah');
        }

        $this->patch('/admin/products/'.$product->id, array_replace($payload, [
            'motor_w' => '0', 'max_range_km' => '-5', 'battery_v' => '1e3', 'battery_ah' => '5.555',
        ]))->assertSessionHasErrors(['motor_w', 'max_range_km', 'battery_v', 'battery_ah']);
        $this->patch('/admin/products/'.$product->id, array_replace($payload, [
            'motor_w' => '350', 'battery_ah' => '', 'max_range_km' => '',
        ]))->assertSessionHasNoErrors();
        $this->get('/')->assertSee('350W')->assertSee('48V')->assertDontSee('15.25Ah')->assertDontSee('65.5 km');
    }

    public function test_all_product_endpoints_are_role_protected(): void
    {
        $product = Product::factory()->create();
        $routes = [['get', '/admin/products'], ['get', '/admin/products/create'], ['get', '/admin/products/'.$product->id], ['get', '/admin/products/'.$product->id.'/edit'], ['post', '/admin/products'], ['patch', '/admin/products/'.$product->id], ['delete', '/admin/products/'.$product->id]];
        foreach ($routes as [$method,$url]) {
            $this->$method($url)->assertRedirect('/admin/login');
        }
        $this->actingAs(User::factory()->create());
        foreach ($routes as [$method,$url]) {
            $this->$method($url)->assertForbidden();
        }
        $this->assertDatabaseCount('products', 1);
    }

    public function test_admin_can_create_read_update_visibility_and_archive_without_deleting_media(): void
    {
        Storage::fake('catalog');
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->get('/admin/products/create')->assertOk();
        $payload = $this->productPayload(['sku' => ' demo-test-001 ', 'main_image' => $this->conceptFile(), 'is_demo' => false, 'demo_key' => 'injected']);
        $this->post('/admin/products', $payload)->assertSessionHasNoErrors()->assertRedirect();
        $product = Product::where('slug', 'demo-test-bicycle')->firstOrFail();
        $this->assertTrue($product->is_demo);
        $this->assertNull($product->demo_key);
        $this->assertSame('DEMO-TEST-001', $product->sku);
        $this->get('/admin/products')->assertOk()->assertSee('DEMO Test bicycle');
        $this->get('/admin/products/'.$product->id)->assertOk()->assertSee('RM 1,200.05');
        $this->get('/admin/products/'.$product->id.'/edit')->assertOk();
        $this->patch('/admin/products/'.$product->id, $this->productPayload(['slug' => $product->slug, 'sku' => $product->sku, 'name' => 'Renamed bicycle', 'is_active' => '0', 'is_featured' => '0']))->assertSessionHasNoErrors();
        $this->assertFalse($product->fresh()->is_active);
        $this->assertFalse($product->fresh()->is_featured);
        $this->patch('/admin/products/'.$product->id, $this->productPayload(['slug' => $product->slug, 'sku' => $product->sku, 'is_active' => '1']))->assertSessionHasNoErrors();
        $this->assertTrue($product->fresh()->is_active);
        $path = $product->fresh()->main_image_path;
        $this->delete('/admin/products/'.$product->id)->assertSessionHasErrors('confirm_archive');
        $this->delete('/admin/products/'.$product->id, ['confirm_archive' => '1'])->assertRedirect('/admin/products');
        $this->assertSoftDeleted($product);
        Storage::disk('catalog')->assertExists($path);
    }

    public function test_new_products_default_to_inactive_without_leaking_internal_fields(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $payload = $this->productPayload();
        unset($payload['is_active'],$payload['is_featured']);
        $this->post('/admin/products', $payload)->assertSessionHasNoErrors();
        $this->assertFalse(Product::firstOrFail()->is_active);
    }

    public function test_invalid_prices_stock_categories_and_preorder_are_rejected_without_writes(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        foreach ([['price' => '-1'], ['price' => '1e3'], ['price' => '1.234'], ['price' => '10000000'], ['price' => '1200', 'compare_at_price' => '1200'], ['stock_quantity' => '-1'], ['stock_quantity' => '1.5'], ['stock_quantity' => '1000001'], ['category_id' => 9999999], ['sale_status' => 'preorder']] as $invalid) {
            $this->post('/admin/products', $this->productPayload($invalid))->assertSessionHasErrors(array_key_first($invalid) === 'price' && isset($invalid['compare_at_price']) ? 'compare_at_price' : array_key_first($invalid));
        }
        $this->assertDatabaseCount('products', 0);
    }

    public function test_unique_fields_and_escaped_plain_text_survive_updates(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $product = Product::factory()->create(['name' => '<script>alert(1)</script>']);
        $this->post('/admin/products', $this->productPayload(['slug' => $product->slug]))->assertSessionHasErrors('slug');
        $this->post('/admin/products', $this->productPayload(['sku' => $product->sku]))->assertSessionHasErrors('sku');
        $this->get('/admin/products/'.$product->id)->assertOk()->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)->assertDontSee('<script>alert(1)</script>', false);
        $this->patch('/admin/products/'.$product->id, $this->productPayload(['slug' => 'new-slug', 'sku' => 'NEW-SKU']))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('products', ['id' => $product->id, 'slug' => 'new-slug', 'sku' => 'NEW-SKU']);
    }
}
