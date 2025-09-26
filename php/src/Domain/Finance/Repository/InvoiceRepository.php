<?php

namespace App\Domain\Finance\Repository;


use App\Domain\Finance\Contractor\ContractorId;
use App\Domain\Finance\Invoice\Invoice;
use App\Domain\Finance\Invoice\InvoiceId;
use DateTimeImmutable;

interface InvoiceRepository
{
    public function get(InvoiceId $id) : ?Invoice;

    public function save(Invoice $invoice) : void;

    public function overdueUnpaidTotalForContractor(
        ContractorId $contractorId,
        DateTimeImmutable $now
    ) : int;

    /**
     * @return iterable<Invoice>
     */
    public function iterateOverdueUnpaid(DateTimeImmutable $now) : iterable;
}
