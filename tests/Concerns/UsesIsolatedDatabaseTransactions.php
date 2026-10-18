<?php

namespace Tests\Concerns;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\Support\TestDatabaseGuard;

trait UsesIsolatedDatabaseTransactions
{
    use DatabaseTransactions {
        beginDatabaseTransaction as private beginIsolatedTransaction;
    }

    public function beginDatabaseTransaction(): void
    {
        TestDatabaseGuard::assertSafe();
        $this->beginIsolatedTransaction();
    }
}
