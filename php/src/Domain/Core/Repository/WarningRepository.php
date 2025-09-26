<?php

namespace App\Domain\Core\Repository;

use App\Domain\Core\Warning\Warning;

interface WarningRepository
{
    public function save(Warning $warning): void;
}
