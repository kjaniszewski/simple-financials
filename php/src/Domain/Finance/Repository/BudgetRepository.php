<?php

namespace App\Domain\Finance\Repository;

use App\Domain\Finance\Budget\Budget;
use App\Domain\Finance\Budget\BudgetId;

interface BudgetRepository
{
    public function get(BudgetId $id): ?Budget;
    public function save(Budget $budget): void;

    /**
     * @return iterable<Budget>
     */
    public function iterateAll() : iterable;
}
