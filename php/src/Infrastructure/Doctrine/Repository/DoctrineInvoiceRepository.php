<?php

namespace App\Infrastructure\Doctrine\Repository;

use App\Domain\Finance\Contractor\ContractorId;
use App\Domain\Finance\Invoice\Invoice;
use App\Domain\Finance\Invoice\InvoiceId;
use App\Domain\Finance\Repository\InvoiceRepository;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;

final class DoctrineInvoiceRepository implements InvoiceRepository
{
    public function __construct(private readonly EntityManagerInterface $em)
    {
    }

    public function get(InvoiceId $id) : ?Invoice
    {
        return $this->em->find(Invoice::class, $id);
    }

    public function save(Invoice $invoice) : void
    {
        $this->em->persist($invoice);
    }

    public function overdueUnpaidTotalForContractor(ContractorId $contractorId, DateTimeImmutable $now) : int
    {
        $qb = $this->em->createQueryBuilder()
            ->select('COALESCE(SUM(i.amount), 0)')
            ->from(Invoice::class, 'i')
            ->where(
                'i.contractorId = :contractorId'
            )
            ->andWhere('i.paid = 0')
            ->andWhere('i.dueDate < :now')
            ->andWhere('i.deletedAt IS NULL')
            ->setParameters(
                [
                    'contractorId' => $contractorId,
                    'now' => $now
                ]
            );

        $scalar = $qb->getQuery()->getSingleScalarResult();
        return (int)$scalar;
    }

    public function iterateOverdueUnpaid(DateTimeImmutable $now) : iterable
    {
        $qb = $this->em->createQueryBuilder()
            ->select('i')
            ->from(Invoice::class, 'i')
            ->where('i.paid = false')
            ->andWhere('i.dueDate < :now')
            ->andWhere('i.deletedAt IS NULL')
            ->setParameter('now', $now);

        // @phpstan-ignore-next-line
        return $qb->getQuery()->toIterable();
    }
}
