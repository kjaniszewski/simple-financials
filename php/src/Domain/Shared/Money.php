<?php

namespace App\Domain\Shared;

final readonly class Money
{
    private function __construct(private int $amountMinor)
    {
    }

    public static function fromMinor(int $amountMinor) : self
    {
        return new self($amountMinor);
    }

    public function isNegative() : bool
    {
        return $this->amountMinor < 0;
    }

    public function toMinor() : int
    {
        return $this->amountMinor;
    }
}
