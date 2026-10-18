<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Tests\Concerns\UsesIsolatedDatabaseTransactions;
use Tests\TestCase;

class AdminCategoryTest extends TestCase
{
    use UsesIsolatedDatabaseTransactions;

    public function test_every_category_endpoint_rejects_guests_and_customers(): void
    {
        $category = Category::factory()->create();
        $routes = [['get', '/admin/categories'], ['get', '/admin/categories/create'], ['get', '/admin/categories/'.$category->id], ['get', '/admin/categories/'.$category->id.'/edit'], ['post', '/admin/categories'], ['patch', '/admin/categories/'.$category->id], ['delete', '/admin/categories/'.$category->id]];
        foreach ($routes as [$method,$url]) {
            $this->$method($url)->assertRedirect('/admin/login');
        }
        $this->actingAs(User::factory()->create());
        foreach ($routes as [$method,$url]) {
            $this->$method($url)->assertForbidden();
        }
        $this->assertDatabaseCount('categories', 1);
    }

    public function test_admin_can_create_read_edit_and_confirm_delete_an_empty_category(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->get('/admin/categories/create')->assertOk();
        $this->post('/admin/categories', ['name' => 'Demo category', 'description' => 'Plain description', 'is_active' => '1'])->assertSessionHasNoErrors()->assertRedirect();
        $category = Category::where('slug', 'demo-category')->firstOrFail();
        $this->get('/admin/categories')->assertOk()->assertSee('Demo category');
        $this->get('/admin/categories/'.$category->id)->assertOk()->assertSee('Plain description');
        $this->get('/admin/categories/'.$category->id.'/edit')->assertOk();
        $this->patch('/admin/categories/'.$category->id, ['name' => 'Renamed', 'slug' => 'demo-category', 'description' => 'Changed', 'is_active' => '0'])->assertSessionHasNoErrors();
        $this->assertFalse($category->fresh()->is_active);
        $this->delete('/admin/categories/'.$category->id)->assertSessionHasErrors('confirm_delete');
        $this->delete('/admin/categories/'.$category->id, ['confirm_delete' => '1'])->assertSessionHasNoErrors()->assertRedirect('/admin/categories');
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_validation_and_child_archives_protect_category_data(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $product = Product::factory()->create();
        $category = $product->category;
        $product->delete();
        $this->post('/admin/categories', ['name' => 'Duplicate', 'slug' => $category->slug, 'is_active' => 1])->assertSessionHasErrors('slug');
        $this->post('/admin/categories', ['name' => 'Bad', 'slug' => '../path', 'is_active' => 'maybe'])->assertSessionHasErrors(['slug', 'is_active']);
        $this->delete('/admin/categories/'.$category->id, ['confirm_delete' => '1'])->assertSessionHasErrors('category');
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
        $this->get('/admin/categories/99999999')->assertNotFound();
    }
}
