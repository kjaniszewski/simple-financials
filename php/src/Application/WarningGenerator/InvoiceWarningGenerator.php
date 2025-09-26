<?php

namespace App\Application\WarningGenerator;

use App\Domain\Core\Repository\WarningRepository;
use App\Domain\Core\Warning\Warning;
use App\Domain\Core\Warning\WarningCategory;
use App\Domain\Core\Warning\WarningSubject;
use App\Domain\Finance\Repository\InvoiceRepository;
use App\Domain\Shared\TransactionalSession;
use DateTimeImmutable;

final class InvoiceWarningGenerator implements WarningGenerator
{
    public function __construct(
        private InvoiceRepository $invoices,
        private WarningRepository $warnings,
        private TransactionalSession $tx
    ) {
    }

    public function generate(): WarningGenerationReport
    {
        $report = WarningGenerationReport::empty(WarningCategory::INVOICE_OVERDUE->value);

        return $this->tx->transactional(function () use ($report) {
            $now = new DateTimeImmutable();
            $activeSubjects = [];

            foreach ($this->invoices->iterateOverdueUnpaid($now) as $invoice) {
                $subject = WarningSubject::invoice($invoice->id()->toString());
                $activeSubjects[$subject->id()] = true;

                $open = $this->warnings->findOpenBySubjectAndCategory($subject, WarningCategory::INVOICE_OVERDUE);
                if ($open) {
                    $open->sustain();
                    $this->warnings->save($open);
                    $report->addSustained();
                } else {
                    $warning = Warning::open($subject, WarningCategory::INVOICE_OVERDUE);
                    $this->warnings->save($warning);
                    $report->addAdded();
                }
            }

            foreach ($this->warnings->iterateOpenByCategory(WarningCategory::INVOICE_OVERDUE) as $open) {
                if (!isset($activeSubjects[$open->subject()->id()])) {
                    $open->close();
                    $this->warnings->save($open);
                    $report->addClosed();
                }
            }

            return $report;
        });
    }
}
