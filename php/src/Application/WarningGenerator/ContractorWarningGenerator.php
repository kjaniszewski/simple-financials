<?php

namespace App\Application\WarningGenerator;

use App\Domain\Core\Repository\WarningRepository;
use App\Domain\Core\Warning\Warning;
use App\Domain\Core\Warning\WarningCategory;
use App\Domain\Core\Warning\WarningSubject;
use App\Domain\Finance\Repository\ContractorRepository;
use App\Domain\Finance\Repository\InvoiceRepository;
use App\Domain\Shared\TransactionalSession;
use DateTimeImmutable;

final class ContractorWarningGenerator implements WarningGenerator
{
    private const THRESHOLD_MINOR = 15000 * 100;

    public function __construct(
        private ContractorRepository $contractors,
        private InvoiceRepository $invoices,
        private WarningRepository $warnings,
        private TransactionalSession $tx
    ) {
    }

    public function generate() : WarningGenerationReport
    {
        $report = WarningGenerationReport::empty(WarningCategory::CONTRACTOR_DEBT_LIMIT_EXCEEDED->value);
        $now = new DateTimeImmutable();

        return $this->tx->transactional(function () use ($report, $now) {
            foreach ($this->contractors->iterateAll() as $contractor) {
                $sumMinor = $this->invoices->overdueUnpaidTotalForContractor($contractor->id(), $now);
                $subject = WarningSubject::contractor($contractor->id()->toString());

                $open = $this->warnings->findOpenBySubjectAndCategory(
                    $subject,
                    WarningCategory::CONTRACTOR_DEBT_LIMIT_EXCEEDED
                );

                if ($sumMinor > self::THRESHOLD_MINOR) {
                    echo "Contractor {$contractor->id()->toString()} has overdue invoices, amount: {$sumMinor}\n";
                    if ($open) {
                        $open->sustain();
                        $this->warnings->save($open);
                        $report->addSustained();
                    } else {
                        $warning = Warning::open($subject, WarningCategory::CONTRACTOR_DEBT_LIMIT_EXCEEDED, $now);
                        $this->warnings->save($warning);
                        $report->addAdded();
                    }
                } else if ($open) {
                    $open->close();
                    $this->warnings->save($open);
                    $report->addClosed();
                }
            }

            return $report;
        });
    }
}
