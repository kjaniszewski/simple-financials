<?php

namespace App\Infrastructure\Doctrine\Type;

use App\Domain\Finance\Invoice\InvoiceNumber;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Type;

final class InvoiceNumberType extends Type
{
    public const NAME = 'invoice_number';

    public function getSQLDeclaration(array $column, AbstractPlatform $platform) : string
    {
        return $platform->getVarcharTypeDeclarationSQL(['length' => 190]);
    }

    public function convertToPHPValue($value, AbstractPlatform $platform) : ?InvoiceNumber
    {
        if ($value === null || $value instanceof InvoiceNumber) {
            return $value;
        }

        // @phpstan-ignore-next-line
        return InvoiceNumber::fromString((string)$value);
    }

    public function convertToDatabaseValue($value, AbstractPlatform $platform) : ?string
    {
        if ($value === null) {
            return null;
        }

        // @phpstan-ignore-next-line
        return $value instanceof InvoiceNumber ? $value->toString() : (string)$value;
    }

    public function getName() : string
    {
        return self::NAME;
    }

    public function requiresSQLCommentHint(AbstractPlatform $platform) : bool
    {
        return true;
    }
}
