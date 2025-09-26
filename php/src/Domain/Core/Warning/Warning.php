<?php

namespace App\Domain\Core\Warning;

use App\Domain\Finance\ValueObject\Timestamps;
use App\Domain\Shared\AggregateRoot;
use App\Domain\Shared\SoftDeletable;
use DateTimeImmutable;

final class Warning extends AggregateRoot
{
    use SoftDeletable;
    use Timestamps;

    private DateTimeImmutable $createdAt;
    private DateTimeImmutable $updatedAt;
    private WarningState $state;
    private ?DateTimeImmutable $closedAt = null;

    private function __construct(
        private WarningId $id,
        private WarningSubject $subject,
        private WarningCategory $category
    ) {
        $this->state = WarningState::OPEN;
        $this->initTimestamps(new DateTimeImmutable());
    }

    public static function open(WarningSubject $subject, WarningCategory $category) : self
    {
        return new self(WarningId::new(), $subject, $category);
    }

    public function id() : WarningId
    {
        return $this->id;
    }

    public function subject() : WarningSubject
    {
        return $this->subject;
    }

    public function category() : WarningCategory
    {
        return $this->category;
    }

    public function state() : WarningState
    {
        return $this->state;
    }

    public function closedAt() : ?DateTimeImmutable
    {
        return $this->closedAt;
    }

    public function sustain() : void
    {
        $this->touch(new DateTimeImmutable());
    }

    public function close() : void
    {
        if ($this->state === WarningState::CLOSED) {
            return;
        }

        $this->state = WarningState::CLOSED;
        $this->touch(new DateTimeImmutable());
    }

    public function isSameKind(WarningSubject $subject, WarningCategory $category) : bool
    {
        return $this->category === $category && $this->subject->equals($subject);
    }
}
