<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\Concerns\UsesIsolatedDatabaseTransactions;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use UsesIsolatedDatabaseTransactions;

    public function test_guest_is_redirected_to_the_separate_admin_sign_in(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk()->assertSee('Administrator sign in');
    }

    public function test_customer_cannot_access_admin_even_with_an_intended_admin_url(): void
    {
        $user = User::factory()->create(['password' => 'Synthetic-pass-123']);
        $this->withSession(['url.intended' => url('/admin')])->post('/login', ['email' => $user->email, 'password' => 'Synthetic-pass-123'])->assertRedirect('/account');
        $this->get('/admin')->assertForbidden()->assertSee('Access denied');
    }

    public function test_customer_credentials_are_rejected_by_admin_login(): void
    {
        $user = User::factory()->create(['password' => 'Synthetic-pass-123']);
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'Synthetic-pass-123', 'role' => 'admin'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_can_sign_in_and_access_the_protected_landing(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'password' => 'Synthetic-pass-123']);
        $this->post('/admin/login', ['email' => $admin->email, 'password' => 'Synthetic-pass-123'])->assertRedirect('/admin');
        $this->assertAuthenticatedAs($admin);
        $this->get('/admin')->assertOk()->assertSee('Administrator workspace')->assertSee($admin->name)->assertDontSee($admin->password);
    }

    public function test_authenticated_users_leave_guest_forms_for_their_own_landing(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/register')->assertRedirect('/account');
        $this->get('/admin/login')->assertRedirect('/account');
    }

    public function test_admin_role_is_not_publicly_mass_assignable(): void
    {
        $user = User::create(['name' => 'Mass Assignment Test', 'email' => 'mass@example.test', 'password' => 'Synthetic-pass-123', 'role' => 'admin']);
        $this->assertSame('customer', $user->fresh()->role);
    }
}
