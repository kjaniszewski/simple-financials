<?php

namespace App\Infrastructure\Doctrine\Type;


use App\Domain\Finance\Contractor\ContractorId;

final class ContractorIdType extends AbstractUuidBackedIdType
{
    public const NAME = 'contractor_id';

    public function getName() : string
    {
        return self::NAME;
    }

    protected function className() : string
    {
        return ContractorId::class;
    }
}
