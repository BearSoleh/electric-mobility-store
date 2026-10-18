<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\UsesIsolatedDatabaseTransactions;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use UsesIsolatedDatabaseTransactions;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
