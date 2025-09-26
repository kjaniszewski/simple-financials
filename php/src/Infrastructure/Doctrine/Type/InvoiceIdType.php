<?php

namespace App\Infrastructure\Doctrine\Type;


use App\Domain\Finance\Invoice\InvoiceId;

final class InvoiceIdType extends AbstractUuidBackedIdType
{
    public const NAME = 'invoice_id';

    public function getName() : string
    {
        return self::NAME;
    }

    protected function className() : string
    {
        return InvoiceId::class;
    }
}
