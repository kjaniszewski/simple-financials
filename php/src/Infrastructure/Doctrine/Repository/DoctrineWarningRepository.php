<?php

namespace App\Infrastructure\Doctrine\Repository;

use App\Domain\Core\Repository\WarningRepository;
use App\Domain\Core\Warning\Warning;
use App\Domain\Core\Warning\WarningCategory;
use App\Domain\Core\Warning\WarningState;
use App\Domain\Core\Warning\WarningSubject;
use Doctrine\ORM\EntityManagerInterface;

final class DoctrineWarningRepository implements WarningRepository
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    public function save(Warning $warning) : void
    {
        $this->em->persist($warning);
    }

    public function findOpenBySubjectAndCategory(WarningSubject $subject, WarningCategory $category) : ?Warning
    {
        $qb = $this->em->createQueryBuilder()
            ->select('w')
            ->from(Warning::class, 'w')
            ->where('w.category = :category')
            ->andWhere('w.state = :state')
            ->andWhere('w.subject.type = :subjectType')
            ->andWhere('w.subject.id = :subjectId')
            ->andWhere('w.deletedAt IS NULL')
            ->setParameters([
               'category'   => $category,
               'state' => WarningState::OPEN,
               'subjectType' => $subject->type(),
               'subjectId'   => $subject->id(),
            ])
            ->setMaxResults(1);

        // @phpstan-ignore-next-line
        return $qb->getQuery()->getOneOrNullResult();
    }

    public function iterateOpenByCategory(WarningCategory $category) : iterable
    {
        $qb = $this->em->createQueryBuilder()
            ->select('w')
            ->from(Warning::class, 'w')
            ->where('w.category = :cat')
            ->andWhere('w.state = :state')
            ->andWhere('w.deletedAt IS NULL')
            ->setParameters(['cat' => $category, 'state' => WarningState::OPEN]);

        // @phpstan-ignore-next-line
        return $qb->getQuery()->toIterable();
    }
}
