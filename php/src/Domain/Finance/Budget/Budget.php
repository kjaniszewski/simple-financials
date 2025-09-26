<?php

namespace App\Domain\Finance\Budget;

use App\Domain\Finance\ValueObject\Timestamps;
use App\Domain\Shared\AggregateRoot;
use App\Domain\Shared\Money;
use App\Domain\Shared\SoftDeletable;
use DateTimeImmutable;

final class Budget extends AggregateRoot
{
    use Timestamps;
    use SoftDeletable;

    public function __construct(
        private BudgetId $id,
        private string $name,
        private Money $balance
    ) {
        $this->initTimestamps(new DateTimeImmutable());
    }

    public function id() : BudgetId
    {
        return $this->id;
    }

    public function name() : string
    {
        return $this->name;
    }

    public function balance() : Money
    {
        return $this->balance;
    }

    public function rename(string $name) : void
    {
        $this->name = $name;
        $this->touch(new DateTimeImmutable());
    }

    public function updateBalance(Money $balance) : void
    {
        $this->balance = $balance;
        $this->touch(new DateTimeImmutable());
    }

    public function isBelowZero() : bool
    {
        return $this->balance->isNegative();
    }
}
