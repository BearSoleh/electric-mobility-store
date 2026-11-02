<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use App\Services\Cart\SessionCart;
use Illuminate\Support\Facades\Auth;
use Tests\Concerns\UsesIsolatedDatabaseTransactions;
use Tests\TestCase;

class CheckoutAuthTest extends TestCase
{
    use UsesIsolatedDatabaseTransactions;

    public function test_guest_cart_survives_customer_login_and_returns_only_to_checkout(): void
    {
        $p = Product::factory()->create();
        $u = User::factory()->create(['password' => 'Synthetic-pass-123']);
        $this->post('/cart/items/'.$p->id, ['quantity' => 1]);
        $old = session()->getId();
        $this->get('/checkout')->assertRedirect('/login');
        $this->post('/login', ['email' => $u->email, 'password' => 'Synthetic-pass-123'])->assertRedirect('/checkout');
        $this->assertNotSame($old, session()->getId());
        $this->assertNull(session('checkout_after_auth'));
        $this->assertNull(session('url.intended'));
        $this->get('/checkout')->assertOk()->assertSee('Place demo order');
        $this->assertSame(1, app(SessionCart::class)->snapshot()->unitCount);
    }

    public function test_registration_from_checkout_preserves_cart_and_logout_clears_it(): void
    {
        $p = Product::factory()->create();
        $this->post('/cart/items/'.$p->id, ['quantity' => 1]);
        $this->get('/checkout')->assertRedirect('/login');
        $this->post('/register', ['name' => 'Demo Customer', 'email' => 'new-checkout@example.test', 'password' => 'Synthetic-pass-123', 'password_confirmation' => 'Synthetic-pass-123'])->assertRedirect('/checkout');
        $this->get('/checkout')->assertOk();
        $this->assertNotNull(session('checkout_quote_v1'));
        $this->post('/logout')->assertRedirect('/');
        $this->assertNull(session('checkout_quote_v1'));
        $this->get('/cart')->assertSee('Your cart is empty.');
    }

    public function test_admin_cannot_checkout_and_external_intended_urls_are_not_followed(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'password' => 'Synthetic-pass-123']);
        $this->withSession(['checkout_after_auth' => true, 'url.intended' => 'https://outside.example.test']);
        $this->post('/admin/login', ['email' => $admin->email, 'password' => 'Synthetic-pass-123'])->assertRedirect('/admin');
        $this->assertNull(session('checkout_after_auth'));
        $this->get('/checkout')->assertForbidden();
        $this->post('/checkout', [])->assertForbidden();
        $this->post('/logout');
        $customer = User::factory()->create(['password' => 'Synthetic-pass-123']);
        $this->withSession(['url.intended' => 'https://outside.example.test']);
        $this->post('/login', ['email' => $customer->email, 'password' => 'Synthetic-pass-123'])->assertRedirect('/account');
    }

    public function test_remembered_customer_passes_checkout_auth_without_changing_default_login_destination(): void
    {
        $u = User::factory()->create(['password' => 'Synthetic-pass-123']);
        $response = $this->post('/login', ['email' => $u->email, 'password' => 'Synthetic-pass-123', 'remember' => true])->assertRedirect('/account');
        $cookieName = Auth::guard()->getRecallerName();
        $cookie = $response->getCookie($cookieName)->getValue();
        session()->flush();
        Auth::forgetGuards();
        $this->withCookie($cookieName, $cookie)->get('/checkout')->assertRedirect('/cart');
    }
}
