<?php

namespace App\Domain\Shared;

use DateTimeImmutable;

trait SoftDeletable
{
    private ?DateTimeImmutable $deletedAt = null;

    public function delete(DateTimeImmutable $at) : void
    {
        $this->deletedAt = $at;
    }

    public function isDeleted() : bool
    {
        return null !== $this->deletedAt;
    }

    public function deletedAt() : ?DateTimeImmutable
    {
        return $this->deletedAt;
    }
}
