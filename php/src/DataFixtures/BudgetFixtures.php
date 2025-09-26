<?php

namespace App\DataFixtures;

use App\Domain\Finance\Budget\Budget;
use App\Domain\Finance\Budget\BudgetId;
use App\Domain\Finance\Contractor\Contractor;
use App\Domain\Finance\Contractor\ContractorId;
use App\Domain\Finance\Invoice\Invoice;
use App\Domain\Finance\Invoice\InvoiceId;
use App\Domain\Finance\Invoice\InvoiceNumber;
use App\Domain\Shared\Money;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class BudgetFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();

        for ($i = 0; $i < 20; ++$i) {
            $budget = new Budget(
                BudgetId::new(),
                $faker->name,
                Money::fromMinor($faker->numberBetween(-10000000, 10000000))
            );

            $manager->persist($budget);
        }

        $manager->flush();
    }
}
