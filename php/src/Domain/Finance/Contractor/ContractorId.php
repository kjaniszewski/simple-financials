<?php

namespace App\Domain\Finance\Contractor;

use App\Domain\Shared\Uuid;

final readonly class ContractorId
{
    private function __construct(private Uuid $uuid)
    {
    }

    public static function new() : self
    {
        return new self(Uuid::new());
    }

    public static function fromString(string $id) : self
    {
        return new self(Uuid::fromString($id));
    }

    public function toString() : string
    {
        return $this->uuid->toString();
    }

    public function __toString() : string
    {
        return $this->toString();
    }
}
