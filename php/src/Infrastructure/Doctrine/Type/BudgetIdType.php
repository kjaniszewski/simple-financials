<?php

namespace App\Infrastructure\Doctrine\Type;


use App\Domain\Finance\Budget\BudgetId;

final class BudgetIdType extends AbstractUuidBackedIdType
{
    public const NAME = 'budget_id';

    public function getName() : string
    {
        return self::NAME;
    }

    protected function className() : string
    {
        return BudgetId::class;
    }
}
