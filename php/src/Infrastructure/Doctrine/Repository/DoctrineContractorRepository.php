<?php

namespace App\Infrastructure\Doctrine\Repository;

use App\Domain\Finance\Contractor\Contractor;
use App\Domain\Finance\Contractor\ContractorId;
use App\Domain\Finance\Repository\ContractorRepository;
use Doctrine\ORM\EntityManagerInterface;

final class DoctrineContractorRepository implements ContractorRepository
{
    public function __construct(private readonly EntityManagerInterface $em)
    {
    }

    public function get(ContractorId $id) : ?Contractor
    {
        return $this->em->find(Contractor::class, $id);
    }

    public function save(Contractor $contractor) : void
    {
        $this->em->persist($contractor);
    }

    public function iterateAll() : iterable
    {
        $qb = $this->em->createQueryBuilder()
            ->select('c')
            ->from(Contractor::class, 'c')
            ->where('c.deletedAt IS NULL');

        // @phpstan-ignore-next-line
        return $qb->getQuery()->toIterable();
    }
}
