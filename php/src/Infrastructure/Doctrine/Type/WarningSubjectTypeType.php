<?php

namespace App\Infrastructure\Doctrine\Type;

use App\Domain\Core\Warning\WarningSubjectType;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Type;

final class WarningSubjectTypeType extends Type
{
    public const NAME = 'warning_subject_type';

    public function getSQLDeclaration(array $column, AbstractPlatform $platform) : string
    {
        return $platform->getVarcharTypeDeclarationSQL(['length' => 32]);
    }

    public function convertToPHPValue($value, AbstractPlatform $platform) : ?WarningSubjectType
    {
        if ($value === null || $value instanceof WarningSubjectType) {
            return $value;
        }

        // @phpstan-ignore-next-line
        return WarningSubjectType::from((string)$value);
    }

    public function convertToDatabaseValue($value, AbstractPlatform $platform) : ?string
    {
        if ($value === null) {
            return null;
        }

        // @phpstan-ignore-next-line
        return $value instanceof WarningSubjectType ? $value->value : (string)$value;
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
