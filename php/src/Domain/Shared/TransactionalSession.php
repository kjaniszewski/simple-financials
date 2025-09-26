<?php

namespace App\Domain\Shared;

interface TransactionalSession
{
    /**
     * @template T
     * @param callable(): T $fn
     * @phpstan-param callable(): T $fn
     * @return T
     */
    public function transactional(callable $fn) : mixed;
}
