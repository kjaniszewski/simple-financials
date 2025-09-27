<?php

namespace App\Application\WarningGenerator;

use App\Domain\Core\Repository\WarningRepository;
use App\Domain\Core\Warning\Warning;
use App\Domain\Core\Warning\WarningCategory;
use App\Domain\Core\Warning\WarningSubject;
use App\Domain\Finance\Repository\BudgetRepository;
use App\Domain\Shared\TransactionalSession;

final class BudgetWarningGenerator implements WarningGenerator
{
    public function __construct(
        private readonly BudgetRepository $budgets,
        private readonly WarningRepository $warnings,
        private readonly TransactionalSession $tx
    ) {
    }

    public function generate(): WarningGenerationReport
    {
        $report = WarningGenerationReport::empty(WarningCategory::BUDGET_BELOW_ZERO->value);

        return $this->tx->transactional(fn: function () use ($report): WarningGenerationReport {
            $activeSubjects = [];
            $closedSubjects = [];

            foreach ($this->budgets->iterateAll() as $budget) {
                $subject = WarningSubject::budget($budget->id()->toString());

                if ($budget->isBelowZero()) {
                    $activeSubjects[$subject->id()] = true;
                    $open = $this->warnings->findOpenBySubjectAndCategory($subject, WarningCategory::BUDGET_BELOW_ZERO);
                    if ($open) {
                        $open->sustain();
                        $this->warnings->save($open);
                        $report->addSustained();
                    } else {
                        $warning = Warning::open($subject, WarningCategory::BUDGET_BELOW_ZERO);
                        $this->warnings->save($warning);
                        $report->addAdded();
                    }
                } else {
                    $open = $this->warnings->findOpenBySubjectAndCategory($subject, WarningCategory::BUDGET_BELOW_ZERO);
                    if ($open) {
                        $closedSubjects[$subject->id()] = true;
                        $open->close();
                        $this->warnings->save($open);
                        $report->addClosed();
                    }
                }
            }

            foreach ($this->warnings->iterateOpenByCategory(WarningCategory::BUDGET_BELOW_ZERO) as $open) {
                if (!isset($activeSubjects[$open->subject()->id()]) && !isset($closedSubjects[$open->subject()->id()])) {
                    $open->close();
                    $this->warnings->save($open);
                    $report->addClosed();
                }
            }

            return $report;
        });
    }
}
