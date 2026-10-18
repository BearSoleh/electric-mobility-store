<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\Concerns\UsesIsolatedDatabaseTransactions;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use UsesIsolatedDatabaseTransactions;

    private function registration(array $changes = []): array
    {
        return array_merge(['name' => 'Test Rider', 'email' => 'rider@example.test', 'password' => 'Synthetic-pass-123', 'password_confirmation' => 'Synthetic-pass-123'], $changes);
    }

    public function test_registration_normalizes_email_hashes_password_and_cannot_create_admin(): void
    {
        $this->withSession(['cart_marker' => 'preserved']);
        $oldSession = session()->getId();
        $this->post('/register', $this->registration(['email' => ' Rider@Example.Test ', 'role' => 'admin']))->assertRedirect('/account');
        $user = User::where('email', 'rider@example.test')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertSame('customer', $user->role);
        $this->assertTrue(Hash::check('Synthetic-pass-123', $user->password));
        $this->assertNotSame($oldSession, session()->getId());
        $this->assertSame('preserved', session('cart_marker'));
    }

    public function test_duplicate_email_is_rejected_without_another_user(): void
    {
        User::factory()->create(['email' => 'rider@example.test']);
        $this->post('/register', $this->registration())->assertSessionHasErrors('email');
        $this->assertSame(1, User::where('email', 'rider@example.test')->count());
        $this->assertGuest();
    }

    public function test_registration_rejects_passwords_over_bcrypt_byte_limit_including_multibyte(): void
    {
        foreach ([str_repeat('x', 72).'suffix', str_repeat('é', 40)] as $password) {
            $this->post('/register', $this->registration(['password' => $password, 'password_confirmation' => $password]))->assertSessionHasErrors('password');
        }
        $this->assertDatabaseCount('users', 0);
    }

    public function test_login_rejects_a_different_password_sharing_the_first_72_bytes(): void
    {
        $prefix = str_repeat('x', 72);
        $user = User::factory()->create(['password' => $prefix]);
        $this->post('/login', ['email' => $user->email, 'password' => $prefix.'different-suffix'])->assertSessionHasErrors('password');
        $this->assertGuest();
    }

    public function test_remember_cookie_restores_a_lost_session_and_is_rejected_after_logout(): void
    {
        $user = User::factory()->create(['email' => 'remember@example.test', 'password' => 'Synthetic-pass-123']);
        $response = $this->post('/login', ['email' => $user->email, 'password' => 'Synthetic-pass-123', 'remember' => true]);
        $cookieName = Auth::guard()->getRecallerName();
        $cookie = $response->getCookie($cookieName)->getValue();
        session()->flush();
        Auth::forgetGuards();
        $this->withCookie($cookieName, $cookie)->get('/account')->assertOk();
        $this->assertAuthenticatedAs($user);
        $this->post('/logout')->assertRedirect('/');
        session()->flush();
        Auth::forgetGuards();
        $this->withCookie($cookieName, $cookie)->get('/account')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_registration_rejects_invalid_fields_and_mismatched_passwords(): void
    {
        $this->post('/register', $this->registration(['name' => '', 'email' => 'invalid', 'password' => 'short', 'password_confirmation' => 'different']))
            ->assertSessionHasErrors(['name', 'email', 'password']);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_is_rate_limited(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/register', [])->assertSessionHasErrors();
        }
        $this->post('/register', [])->assertStatus(429);
    }

    public function test_customer_can_sign_in_with_normalized_email_and_keep_intended_account(): void
    {
        $user = User::factory()->create(['email' => 'rider@example.test', 'password' => 'Synthetic-pass-123']);
        $this->withSession(['url.intended' => url('/account'), 'cart_marker' => 'preserved']);
        $oldSession = session()->getId();
        $this->post('/login', ['email' => ' RIDER@EXAMPLE.TEST ', 'password' => 'Synthetic-pass-123'])->assertRedirect('/account');
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($oldSession, session()->getId());
        $this->assertSame('preserved', session('cart_marker'));
    }

    public function test_remember_me_creates_the_remember_cookie(): void
    {
        User::factory()->create(['email' => 'rider@example.test', 'password' => 'Synthetic-pass-123']);
        $response = $this->post('/login', ['email' => 'rider@example.test', 'password' => 'Synthetic-pass-123', 'remember' => true]);
        $response->assertCookie(Auth::guard()->getRecallerName());
    }

    public function test_invalid_login_does_not_authenticate_or_flash_the_password(): void
    {
        User::factory()->create(['email' => 'rider@example.test']);
        $this->post('/login', ['email' => 'rider@example.test', 'password' => 'incorrect-secret'])
            ->assertSessionHasErrors('email')->assertSessionMissing('_old_input.password');
        $this->assertGuest();
    }

    public function test_login_is_throttled_after_five_failed_attempts(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/login', ['email' => 'nobody@example.test', 'password' => 'incorrect-secret'])->assertSessionHasErrors('email');
        }
        $this->post('/login', ['email' => 'nobody@example.test', 'password' => 'incorrect-secret'])
            ->assertSessionHasErrors('email');
        $this->assertStringContainsString('Too many sign-in attempts.', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_logout_invalidates_the_session(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->withSession(['private_marker' => 'remove'])->post('/logout')->assertRedirect('/');
        $this->assertGuest();
        $this->assertNull(session('private_marker'));
    }

    public function test_account_requires_login_and_only_shows_current_identity(): void
    {
        $this->get('/account')->assertRedirect('/login');
        $user = User::factory()->create(['name' => 'Current Rider', 'email' => 'current@example.test']);
        User::factory()->create(['email' => 'other@example.test']);
        $this->actingAs($user)->get('/account')->assertOk()->assertSee('Current Rider')->assertSee('current@example.test')->assertDontSee('other@example.test')->assertDontSee($user->password);
    }

    public function test_customer_login_does_not_redirect_to_admin_or_external_intended_url(): void
    {
        $user = User::factory()->create(['email' => 'rider@example.test', 'password' => 'Synthetic-pass-123']);
        $this->withSession(['url.intended' => 'https://example.invalid/account'])->post('/login', ['email' => $user->email, 'password' => 'Synthetic-pass-123'])->assertRedirect('/account');
    }
}
