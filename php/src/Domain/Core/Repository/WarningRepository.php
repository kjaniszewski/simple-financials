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
     * @param WarningCategory $CONTRACTOR_DEBT_LIMIT_EXCEEDED
     * @return Warning|null
     */
    public function findOpenBySubjectAndCategory(
        WarningSubject $subject,
        WarningCategory $CONTRACTOR_DEBT_LIMIT_EXCEEDED
    ) : ?Warning;
}
