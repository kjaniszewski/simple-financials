<?php

namespace App\Infrastructure\Doctrine;

use App\Domain\Shared\TransactionalSession;
use Doctrine\ORM\EntityManagerInterface;

final class DoctrineTransactionalSession implements TransactionalSession
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    public function transactional(callable $fn): mixed
    {
        return $this->em->wrapInTransaction(function () use ($fn) {
            $result = $fn();
            $this->em->flush();
            return $result;
        });
    }
}
