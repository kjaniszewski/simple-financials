<?php

namespace App\DataFixtures;

use App\Domain\Finance\Contractor\Contractor;
use App\Domain\Finance\Contractor\ContractorId;
use App\Domain\Finance\Invoice\Invoice;
use App\Domain\Finance\Invoice\InvoiceId;
use App\Domain\Finance\Invoice\InvoiceNumber;
use App\Domain\Shared\Money;
use App\Infrastructure\Doctrine\Type\ContractorIdType;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class ContractorFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();

        for ($i = 0; $i < 20; ++$i) {
            $contractor = new Contractor(
                ContractorId::new(),
                $faker->name
            );

            $manager->persist($contractor);

            for ($j = 0; $j < 10; ++$j) {
                $invoice = new Invoice(
                    InvoiceId::new(),
                    InvoiceNumber::fromString($j . '/' . $i),
                    $contractor->id(),
                    Money::fromMinor($faker->numberBetween(10000, 10000000)),
                    (random_int(0, 100) % 2) === 0,
                    \DateTimeImmutable::createFromMutable((new \DateTime())->modify(random_int(-14, 14) . ' days'))
                );

                $manager->persist($invoice);
            }
        }

        $manager->flush();
    }
}
