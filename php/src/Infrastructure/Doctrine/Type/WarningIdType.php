<?php

namespace App\Infrastructure\Doctrine\Type;


use App\Domain\Core\Warning\WarningId;

final class WarningIdType extends AbstractUuidBackedIdType
{
    public const NAME = 'warning_id';

    public function getName() : string
    {
        return self::NAME;
    }

    protected function className() : string
    {
        return WarningId::class;
    }
}
