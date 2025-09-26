<?php

namespace App\Domain\Finance\Repository;


use App\Domain\Finance\Invoice\Invoice;
use App\Domain\Finance\Invoice\InvoiceId;

interface InvoiceRepository
{
    public function get(InvoiceId $id): ?Invoice;
    public function save(Invoice $invoice): void;
}
