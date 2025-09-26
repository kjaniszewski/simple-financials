<?php

namespace App\Infrastructure\Doctrine\Type;

use App\Domain\Core\Warning\WarningCategory;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Type;

final class WarningCategoryType extends Type
{
    public const NAME = 'warning_category';

    public function getSQLDeclaration(array $column, AbstractPlatform $platform) : string
    {
        return $platform->getVarcharTypeDeclarationSQL(['length' => 100]);
    }

    public function convertToPHPValue($value, AbstractPlatform $platform) : ?WarningCategory
    {
        if ($value === null || $value instanceof WarningCategory) {
            return $value;
        }

        // @phpstan-ignore-next-line
        return WarningCategory::from((string)$value);
    }

    public function convertToDatabaseValue($value, AbstractPlatform $platform) : ?string
    {
        if ($value === null) {
            return null;
        }

        // @phpstan-ignore-next-line
        return $value instanceof WarningCategory ? $value->value : (string)$value;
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
