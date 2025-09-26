<?php

namespace App\Domain\Finance\Invoice;

use App\Domain\Finance\Contractor\ContractorId;
use App\Domain\Finance\ValueObject\Timestamps;
use App\Domain\Shared\AggregateRoot;
use App\Domain\Shared\Money;
use App\Domain\Shared\SoftDeletable;
use DateTimeImmutable;
use InvalidArgumentException;

final class Invoice extends AggregateRoot
{
    use Timestamps;
    use SoftDeletable;

    public function __construct(
        private InvoiceId $id,
        private InvoiceNumber $number,
        private ContractorId $contractorId,
        private Money $amount,
        private bool $paid,
        private DateTimeImmutable $dueDate
    ) {
        $this->initTimestamps(new DateTimeImmutable());
    }

    public function id() : InvoiceId
    {
        return $this->id;
    }

    public function number() : InvoiceNumber
    {
        return $this->number;
    }

    public function contractorId() : ContractorId
    {
        return $this->contractorId;
    }

    public function amount() : Money
    {
        return $this->amount;
    }

    public function dueDate() : DateTimeImmutable
    {
        return $this->dueDate;
    }

    public function isPaid() : bool
    {
        return $this->paid;
    }

    public function markPaid(DateTimeImmutable $now) : void
    {
        $this->paid = true;
        $this->touch($now);
    }

    public function isOverdue(DateTimeImmutable $now) : bool
    {
        return !$this->paid && $this->dueDate < $now;
    }

    public function changeDueDate(DateTimeImmutable $date) : void
    {
        if ($date < $this->createdAt) {
            throw new InvalidArgumentException('Due date cannot be in the past');
        }

        $this->dueDate = $date;
    }

    public function changeAmount(Money $amount) : void
    {
        if ($amount->isNegative()) {
            throw new InvalidArgumentException('Amount cannot be negative');
        }

        $this->amount = $amount;
    }
}
