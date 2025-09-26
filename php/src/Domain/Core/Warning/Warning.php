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

    private function __construct(
        private WarningId $id,
        private WarningSubject $subject,
        private WarningCategory $category
    ) {
        $this->initTimestamps(new DateTimeImmutable());
    }

    public static function open(WarningSubject $subject, WarningCategory $category, DateTimeImmutable $now) : self
    {
        return new self(WarningId::new(), $subject, $category, $now);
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

    public function isSameKind(WarningSubject $subject, WarningCategory $category) : bool
    {
        return $this->category === $category && $this->subject->equals($subject);
    }
}
