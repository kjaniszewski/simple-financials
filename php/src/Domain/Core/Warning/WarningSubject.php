<?php

namespace App\Domain\Core\Warning;

final class WarningSubject
{
    private function __construct(
        private WarningSubjectType $type,
        private string $id
    ) {
    }

    public static function contractor(string $id) : self
    {
        return new self(WarningSubjectType::CONTRACTOR, $id);
    }

    public static function invoice(string $id) : self
    {
        return new self(WarningSubjectType::INVOICE, $id);
    }

    public static function budget(string $id) : self
    {
        return new self(WarningSubjectType::BUDGET, $id);
    }

    public function type() : WarningSubjectType
    {
        return $this->type;
    }

    public function id() : string
    {
        return $this->id;
    }

    public function equals(self $other) : bool
    {
        return $this->type === $other->type && $this->id === $other->id;
    }
}
