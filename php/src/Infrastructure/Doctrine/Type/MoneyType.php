<?php

namespace App\Infrastructure\Doctrine\Type;

use App\Domain\Shared\Money;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Type;

final class MoneyType extends Type
{
    public const NAME = 'money_minor';

    public function getSQLDeclaration(array $column, AbstractPlatform $platform) : string
    {
        return $platform->getBigIntTypeDeclarationSQL($column);
    }

    public function convertToPHPValue($value, AbstractPlatform $platform) : ?Money
    {
        if ($value === null || $value instanceof Money) {
            return $value;
        }

        // @phpstan-ignore-next-line
        return Money::fromMinor((int)$value);
    }

    public function convertToDatabaseValue($value, AbstractPlatform $platform) : ?int
    {
        if ($value === null) {
            return null;
        }

        // @phpstan-ignore-next-line
        return $value instanceof Money ? $value->toMinor() : (int)$value;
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
