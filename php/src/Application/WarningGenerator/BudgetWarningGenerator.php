<?php

namespace App\Application\WarningGenerator;

use App\Domain\Core\Repository\WarningRepository;
use App\Domain\Core\Warning\Warning;
use App\Domain\Core\Warning\WarningCategory;
use App\Domain\Core\Warning\WarningSubject;
use App\Domain\Finance\Repository\BudgetRepository;
use App\Domain\Shared\TransactionalSession;
use DateTimeImmutable;

final class BudgetWarningGenerator implements WarningGenerator
{
    public function __construct(
        private BudgetRepository $budgets,
        private WarningRepository $warnings,
        private TransactionalSession $tx
    ) {}

    public function generate(): WarningGenerationReport
    {
        $report = WarningGenerationReport::empty(WarningCategory::BUDGET_BELOW_ZERO->value);
        $now = new DateTimeImmutable();

        return $this->tx->transactional(function () use ($report, $now) {
            $activeSubjects = [];

            foreach ($this->budgets->iterateAll() as $budget) {
                $subject = WarningSubject::budget($budget->id()->toString());

                if ($budget->isBelowZero()) {
                    $activeSubjects[$subject->id()] = true;
                    $open = $this->warnings->findOpenBySubjectAndCategory($subject, WarningCategory::BUDGET_BELOW_ZERO);
                    if ($open) {
                        $open->sustain($now);
                        $this->warnings->save($open);
                        $report->addSustained();
                    } else {
                        $warning = Warning::open($subject, WarningCategory::BUDGET_BELOW_ZERO, $now);
                        $this->warnings->save($warning);
                        $report->addAdded();
                    }
                } else {
                    $open = $this->warnings->findOpenBySubjectAndCategory($subject, WarningCategory::BUDGET_BELOW_ZERO);
                    if ($open) {
                        $open->close($now);
                        $this->warnings->save($open);
                        $report->addClosed();
                    }
                }
            }

            foreach ($this->warnings->iterateOpenByCategory(WarningCategory::BUDGET_BELOW_ZERO) as $open) {
                if (!isset($activeSubjects[$open->subject()->id()])) {
                    $open->close($now);
                    $this->warnings->save($open);
                    $report->addClosed();
                }
            }

            return $report;
        });
    }
}
