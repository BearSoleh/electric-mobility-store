<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use DOMDocument;
use DOMXPath;
use Tests\Concerns\BuildsCatalogRequests;
use Tests\Concerns\UsesIsolatedDatabaseTransactions;
use Tests\TestCase;

class AdminFormRenderingTest extends TestCase
{
    use BuildsCatalogRequests, UsesIsolatedDatabaseTransactions;

    private function form(string $url): DOMXPath
    {
        $response = $this->get($url)->assertOk();
        $dom = new DOMDocument;
        @$dom->loadHTML($response->getContent());

        return new DOMXPath($dom);
    }

    public function test_edit_inputs_show_saved_values_optional_fields_and_native_constraints(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $product = Product::factory()->create(['name' => 'Saved bicycle', 'price' => '1250.05', 'stock_quantity' => 8]);
        $dom = $this->form('/admin/products/'.$product->id.'/edit');
        $this->assertSame('Saved bicycle', $dom->evaluate('string(//input[@name="name"]/@value)'));
        $this->assertSame('1250.05', $dom->evaluate('string(//input[@name="price"]/@value)'));
        $this->assertSame('8', $dom->evaluate('string(//input[@name="stock_quantity"]/@value)'));
        $this->assertSame(0, $dom->query('//input[@name="brand" or @name="sku" or @name="compare_at_price" or @name="slug"][@required]')->length);
        $this->assertSame('160', $dom->evaluate('string(//input[@name="name"]/@maxlength)'));
        $this->assertSame('1000000', $dom->evaluate('string(//input[@name="stock_quantity"]/@max)'));
        $this->assertSame(1, $dom->query('//form[@data-submit-form]//button[@data-submit-button]')->length);
        $category = $product->category;
        $categoryDom = $this->form('/admin/categories/'.$category->id.'/edit');
        $this->assertSame($category->name, $categoryDom->evaluate('string(//input[@name="name"]/@value)'));
        $this->assertSame(1, $categoryDom->query('//form[@data-submit-form]//button[@data-submit-button]')->length);
    }

    public function test_auth_fields_remain_required_and_passwords_never_render_stored_values(): void
    {
        foreach (['/login' => 2, '/register' => 4] as $url => $count) {
            $dom = $this->form($url);
            $this->assertSame($count, $dom->query('//main//input[@type="text" or @type="email" or @type="password"][@required]')->length);
            $this->assertSame(0, $dom->query('//input[@type="password"][@value!=""]')->length);
        }
    }

    public function test_empty_removal_is_valid_and_malformed_retained_fields_do_not_break_edit_screen(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $product = Product::factory()->create();
        $url = '/admin/products/'.$product->id;
        $this->patch($url, $this->productPayload(['slug' => $product->slug, 'sku' => $product->sku, 'remove_gallery' => null]))->assertSessionHasNoErrors()->assertRedirect();
        $edit = $url.'/edit';
        $this->from($edit)->patch($url, $this->productPayload(['name' => ['bad'], 'category_id' => ['bad'], 'remove_gallery' => 'bad']))->assertSessionHasErrors();
        $this->get($edit)->assertOk();
    }
}
