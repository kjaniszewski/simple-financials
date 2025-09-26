<?php

namespace App\Application\WarningGenerator;

final class GenerateAllWarningsHandler
{
    /** @param iterable<WarningGenerator> $generators */
    public function __construct(
//        private iterable $generators
    )
    {
    }

    /** @return WarningGenerationReport[] */
    public function __invoke() : array
    {
        $reports = [];

        foreach ($this->generators as $generator) {
            $reports[] = $generator->generate();
        }

        return $reports;
    }
}
