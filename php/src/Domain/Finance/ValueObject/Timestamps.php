<?php

namespace App\Domain\Finance\ValueObject;

use DateTimeImmutable;

trait Timestamps
{
    private DateTimeImmutable $createdAt;
    private DateTimeImmutable $updatedAt;

    public function createdAt() : DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function updatedAt() : DateTimeImmutable
    {
        return $this->updatedAt;
    }

    protected function initTimestamps(DateTimeImmutable $now) : void
    {
        $this->createdAt = $now;
        $this->updatedAt = $now;
    }

    protected function touch(DateTimeImmutable $now) : void
    {
        $this->updatedAt = $now;
    }
}
