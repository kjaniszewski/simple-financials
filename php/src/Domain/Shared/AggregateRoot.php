<?php

namespace App\Domain\Shared;

abstract class AggregateRoot
{
    /** @var array<object> */
    private array $domainEvents = [];

    /** @return array<object> */
    public function pullDomainEvents() : array
    {
        $events = $this->domainEvents;
        $this->domainEvents = [];
        return $events;
    }

    protected function record(object $event) : void
    {
        $this->domainEvents[] = $event;
    }
}
