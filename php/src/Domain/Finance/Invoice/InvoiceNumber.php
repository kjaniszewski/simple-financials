<?php

namespace App\Domain\Finance\Invoice;

final readonly class InvoiceNumber
{
    private function __construct(private string $value)
    {
    }

    public static function fromString(string $value) : self
    {
        return new self($value);
    }

    public function toString() : string
    {
        return $this->value;
    }
}
