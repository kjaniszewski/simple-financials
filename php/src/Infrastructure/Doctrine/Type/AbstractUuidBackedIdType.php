<?php

namespace App\Infrastructure\Doctrine\Type;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\ConversionException;
use Doctrine\DBAL\Types\Type;

abstract class AbstractUuidBackedIdType extends Type
{
    abstract protected function className(): string;

    public function getSQLDeclaration(array $column, AbstractPlatform $platform): string
    {
        return $platform->getGuidTypeDeclarationSQL($column);
    }

    public function convertToPHPValue($value, AbstractPlatform $platform)
    {
        if ($value === null || $value instanceof ($cls = $this->className())) {
            return $value;
        }

        // @phpstan-ignore-next-line
        return $cls::fromString((string)$value);
    }

    public function convertToDatabaseValue($value, AbstractPlatform $platform)
    {
        $cls = $this->className();

        if ($value === null) {
            return null;
        }

        if ($value instanceof $cls) {
            // @phpstan-ignore-next-line
            return $value->toString();
        }

        if (is_string($value)) {
            return $value;
        }

        throw ConversionException::conversionFailedInvalidType($value, $this->getName(), ['string', $cls]);
    }

    public function requiresSQLCommentHint(AbstractPlatform $platform): bool
    {
        return true;
    }
}
