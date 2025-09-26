<?php

namespace App\Infrastructure\Doctrine\Repository;

use App\Domain\Finance\Budget\Budget;
use App\Domain\Finance\Budget\BudgetId;
use App\Domain\Finance\Repository\BudgetRepository;
use Doctrine\ORM\EntityManagerInterface;

final class DoctrineBudgetRepository implements BudgetRepository
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    public function get(BudgetId $id) : ?Budget
    {
        return $this->em->find(Budget::class, $id);
    }

    public function save(Budget $budget) : void
    {
        $this->em->persist($budget);
    }

    public function iterateAll() : iterable
    {
        $qb = $this->em->createQueryBuilder()
            ->select('b')
            ->from(Budget::class, 'b')
            ->where('b.deletedAt IS NULL');

        // @phpstan-ignore-next-line
        return $qb->getQuery()->toIterable();
    }
}
