<?php

namespace App\Domain\Finance\Contractor;

use App\Domain\Finance\ValueObject\Timestamps;
use App\Domain\Shared\AggregateRoot;
use App\Domain\Shared\SoftDeletable;
use DateTimeImmutable;

final class Contractor extends AggregateRoot
{
    use Timestamps;
    use SoftDeletable;

    public function __construct(
        private readonly ContractorId $id,
        private string $name
    ) {
        $this->initTimestamps(new DateTimeImmutable());
    }

    public function id() : ContractorId
    {
        return $this->id;
    }

    public function name() : string
    {
        return $this->name;
    }

    public function rename(string $name, DateTimeImmutable $now) : void
    {
        $this->name = $name;
        $this->touch($now);
    }
}
