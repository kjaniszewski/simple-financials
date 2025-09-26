<?php

namespace App\Application\WarningGenerator;

final class WarningGenerationReport
{
    public function __construct(
        public readonly string $category,
        public int $added = 0,
        public int $sustained = 0,
        public int $closed = 0
    ) {
    }

    public static function empty(string $category) : self
    {
        return new self($category, 0, 0, 0);
    }

    public function addAdded(int $n = 1) : void
    {
        $this->added += $n;
    }

    public function addSustained(int $n = 1) : void
    {
        $this->sustained += $n;
    }

    public function addClosed(int $n = 1) : void
    {
        $this->closed += $n;
    }
}
