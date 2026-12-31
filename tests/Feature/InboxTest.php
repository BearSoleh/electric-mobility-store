<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\CanvaDraftSeeder;
use Database\Seeders\DemoCatalogSeeder;
use Database\Seeders\EforgeCatalogSeeder;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\UsesIsolatedDatabaseTransactions;
use Tests\TestCase;

class InboxTest extends TestCase
{
    use UsesIsolatedDatabaseTransactions;

    public function test_only_admin_can_read_and_change_internal_messages(): void
    {
        Mail::fake();
        $data = ['showroom' => 'kk', 'first' => 'Nur', 'email' => 'nur@example.test', 'message' => '<b>Stock?</b>'];
        $this->post('/enquiries', $data + ['status' => 'resolved'])->assertRedirect('/contact#enquiry')->assertSessionHas('enquiry_sent');
        $this->assertDatabaseHas('enquiries', $data + ['status' => 'new']);
        $id = Enquiry::where('email', $data['email'])->firstOrFail()->id;
        $this->get('/admin/enquiries')->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->create())->get('/admin/enquiries')->assertForbidden();
        $this->patch("/admin/enquiries/$id", ['status' => 'read'])->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'admin']))->get('/admin/enquiries?status=new')->assertOk()->assertSee($data['message']);
        $this->patch("/admin/enquiries/$id", ['status' => 'unknown'])->assertSessionHasErrors('status');
        foreach (['read', 'resolved'] as $status) {
            $this->patch("/admin/enquiries/$id", compact('status'))->assertRedirect();
            $this->assertDatabaseHas('enquiries', compact('id', 'status'));
        }
        $this->get('/admin/enquiries?status=new')->assertDontSee($data['email']);
        Mail::assertNothingOutgoing();
    }

    public function test_invalid_and_spam_submissions_are_rejected(): void
    {
        $this->post('/enquiries', ['showroom' => 'invalid', 'email' => 'bad', 'website' => 'spam'])->assertSessionHasErrorsIn('enquiry', ['first', 'email', 'message', 'showroom', 'website']);
        $this->withCookie(config('session.cookie'), session()->getId())->get('/contact')->assertOk()->assertSee('The first field is required.');
        $this->assertDatabaseMissing('enquiries', ['showroom' => 'invalid']);
    }

    public function test_directory_only_contains_customers_and_is_private(): void
    {
        $customer = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($customer)->get('/admin/customers')->assertForbidden();
        $this->get('/admin/customers/'.$customer->id)->assertForbidden();
        $this->actingAs($admin)->get('/admin/customers?q='.urlencode($customer->email))->assertOk()->assertSee($customer->email)->assertDontSee($customer->password);
        $this->get('/admin/customers/'.$customer->id)->assertOk()->assertSee($customer->name);
        $this->get('/admin/customers/'.$admin->id)->assertNotFound();
    }

    public function test_catalogue_drafts_stay_private_and_existing_specs_render(): void
    {
        Storage::fake('catalog');
        $this->seed(DemoCatalogSeeder::class);
        $this->seed(EforgeCatalogSeeder::class);
        $this->seed(CanvaDraftSeeder::class);
        $this->seed(CanvaDraftSeeder::class);
        $this->assertSame(3, Product::where('demo_key', 'like', 'canva-%')->where('is_active', false)->count());
        $this->get('/products/jimove-mc')->assertNotFound();
        $this->get('/products/eforge-v1')->assertOk()->assertSee('Rear seat')->assertSee('4–5 h charge');
        $this->get('/products/superlux-eb1')->assertOk()->assertSee('100 km Eco range');
    }
}
