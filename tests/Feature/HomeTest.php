<?php

namespace Tests\Feature;

use Tests\Concerns\UsesIsolatedDatabaseTransactions;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use UsesIsolatedDatabaseTransactions;

    public function test_home_displays_the_supplied_logo_and_identifies_the_academic_demo(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertViewIs('home')
            ->assertSee('EFORGE | House of Electric Wheelers')
            ->assertSee('EFORGE · A student-built demo store')
            ->assertSee('alt="EFORGE"', false)
            ->assertSee('aria-label="Sign in"', false)
            ->assertSee('aria-label="Cart (0)"', false);
    }
}
