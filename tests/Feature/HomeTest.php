<?php

namespace Tests\Feature;

use Tests\Concerns\UsesIsolatedDatabaseTransactions;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use UsesIsolatedDatabaseTransactions;

    public function test_home_identifies_the_academic_demo_without_claiming_client_branding(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertViewIs('home')
            ->assertSee('Electric Mobility Store — Academic Demo')
            ->assertSee('Academic Demo')
            ->assertDontSee('EFORGE');
    }
}
