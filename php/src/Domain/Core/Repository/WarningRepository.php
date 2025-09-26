<?php

namespace App\Domain\Core\Repository;

use App\Domain\Core\Warning\Warning;
use App\Domain\Core\Warning\WarningCategory;
use App\Domain\Core\Warning\WarningSubject;

interface WarningRepository
{
    public function save(Warning $warning): void;

    /**
     * @param WarningSubject $subject
     * @param WarningCategory $category
     * @return Warning|null
     */
    public function findOpenBySubjectAndCategory(
        WarningSubject $subject,
        WarningCategory $category
    ) : ?Warning;

    /**
     * @return iterable<Warning>
     */
    public function iterateOpenByCategory(WarningCategory $category) : iterable;
}
