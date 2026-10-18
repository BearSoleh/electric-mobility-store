<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\Support\TestDatabaseGuard;
use Tests\TestCase;

class TestDatabaseSafetyTest extends TestCase
{
    public function test_rejects_application_database_before_any_query(): void
    {
        config(['database.connections.mysql.database' => 'emobility_fyp']);
        DB::purge('mysql');

        $this->expectException(RuntimeException::class);
        TestDatabaseGuard::assertSafe();
    }

    public function test_accepts_only_mysql_testing_database(): void
    {
        TestDatabaseGuard::assertSafe();

        $this->assertSame('emobility_fyp_testing', DB::connection()->getDatabaseName());
    }

    public function test_rejects_another_database_driver(): void
    {
        config(['database.default' => 'sqlite']);

        $this->expectException(RuntimeException::class);
        TestDatabaseGuard::assertSafe();
    }
}
