<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\Concerns\UsesIsolatedDatabaseTransactions;
use Tests\TestCase;

class AccountNameTest extends TestCase
{
    use UsesIsolatedDatabaseTransactions;

    public function test_customer_updates_only_their_own_name(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($user)->get('/account')->assertOk()->assertSee('Edit name');
        $this->patch('/account/name', [
            'name' => '  Aina Tan  ', 'id' => $other->id, 'email' => 'changed@example.org', 'role' => 'admin',
        ])->assertRedirect('/account')->assertSessionHas('status');
        $this->assertSame('Aina Tan', $user->fresh()->name);
        $this->assertSame($user->email, $user->fresh()->email);
        $this->assertFalse($user->fresh()->isAdmin());
        $this->assertSame($other->name, $other->fresh()->name);
    }

    public function test_name_requires_a_customer_and_valid_input(): void
    {
        $this->patch('/account/name', ['name' => 'Aina'])->assertRedirect('/login');
        $user = User::factory()->create();
        foreach (['  ', str_repeat('x', 256), ['Aina']] as $invalid) {
            $this->actingAs($user)->patch('/account/name', ['name' => $invalid])->assertSessionHasErrors('name');
        }
        $this->assertSame($user->name, $user->fresh()->name);
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->patch('/account/name', ['name' => 'Aina'])->assertForbidden();
    }
}
