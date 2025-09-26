<?php

namespace App\Domain\Finance\Repository;

use App\Domain\Finance\Contractor\Contractor;
use App\Domain\Finance\Contractor\ContractorId;

interface ContractorRepository
{
    public function get(ContractorId $id): ?Contractor;
    public function save(Contractor $contractor): void;

    /** @return iterable<Contractor> */
    public function iterateAll(): iterable;
}
