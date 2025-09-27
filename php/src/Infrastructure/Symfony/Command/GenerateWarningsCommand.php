<?php

namespace App\Infrastructure\Symfony\Command;

use App\Application\WarningGenerator\GenerateAllWarningsHandler;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:warnings:generate',
    description: 'Generate warnings based on system conditions'
)]
final class GenerateWarningsCommand extends Command
{
    public function __construct(private GenerateAllWarningsHandler $handler)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $reports = ($this->handler)();

        $io->title('Warning generation report');

        $rows = [];
        foreach ($reports as $r) {
            $rows[] = [$r->category, $r->added, $r->sustained, $r->closed];
        }

        $io->table(['Category', 'Added', 'Sustained', 'Closed'], $rows);

        return Command::SUCCESS;
    }
}
