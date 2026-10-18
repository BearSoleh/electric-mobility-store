<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\Concerns\UsesIsolatedDatabaseTransactions;
use Tests\TestCase;

class AdminProvisioningTest extends TestCase
{
    use UsesIsolatedDatabaseTransactions;

    public function test_interactive_command_creates_admin_with_hashed_password(): void
    {
        $this->artisan('app:create-admin')
            ->expectsQuestion('Administrator name', 'Test Administrator')
            ->expectsQuestion('Administrator email', ' ADMIN@EXAMPLE.TEST ')
            ->expectsQuestion('Password (minimum 8 characters)', 'Synthetic-admin-123')
            ->expectsQuestion('Confirm password', 'Synthetic-admin-123')
            ->assertExitCode(0);
        $admin = User::where('email', 'admin@example.test')->firstOrFail();
        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('Synthetic-admin-123', $admin->password));
    }

    public function test_duplicate_email_is_not_promoted_or_overwritten(): void
    {
        $customer = User::factory()->create(['email' => 'existing@example.test']);
        $this->artisan('app:create-admin')
            ->expectsQuestion('Administrator name', 'Do Not Replace')
            ->expectsQuestion('Administrator email', $customer->email)
            ->expectsQuestion('Password (minimum 8 characters)', 'Synthetic-admin-123')
            ->expectsQuestion('Confirm password', 'Synthetic-admin-123')
            ->assertExitCode(1);
        $this->assertSame($customer->name, $customer->fresh()->name);
        $this->assertSame('customer', $customer->fresh()->role);
    }

    public function test_invalid_details_or_password_confirmation_create_nothing(): void
    {
        $this->artisan('app:create-admin')
            ->expectsQuestion('Administrator name', '')
            ->expectsQuestion('Administrator email', 'invalid')
            ->expectsQuestion('Password (minimum 8 characters)', 'short')
            ->expectsQuestion('Confirm password', 'different')
            ->assertExitCode(1);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_admin_password_must_respect_the_bcrypt_byte_limit(): void
    {
        $password = str_repeat('é', 40);
        $this->artisan('app:create-admin')
            ->expectsQuestion('Administrator name', 'Byte Boundary Test')
            ->expectsQuestion('Administrator email', 'byte-boundary@example.test')
            ->expectsQuestion('Password (minimum 8 characters)', $password)
            ->expectsQuestion('Confirm password', $password)
            ->assertExitCode(1);
        $this->assertDatabaseCount('users', 0);
    }
}
