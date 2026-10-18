<?php

namespace Tests\Support;

use Illuminate\Support\Facades\DB;
use RuntimeException;

final class TestDatabaseGuard
{
    public static function assertSafe(): void
    {
        if (! app()->environment('testing')
            || config('database.default') !== 'mysql'
            || DB::connection()->getDatabaseName() !== 'emobility_fyp_testing') {
            throw new RuntimeException('Database tests may only use mysql/emobility_fyp_testing in the testing environment.');
        }
    }
}
