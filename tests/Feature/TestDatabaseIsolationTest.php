<?php

namespace Tests\Feature;

use Tests\TestCase;

class TestDatabaseIsolationTest extends TestCase
{
    public function test_database_connection_targets_the_dedicated_test_database_without_connecting(): void
    {
        $this->assertSame('emobility_fyp_testing', $this->app['db']->connection()->getDatabaseName());
    }
}
