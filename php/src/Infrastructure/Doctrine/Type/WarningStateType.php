<?php

namespace App\Infrastructure\Doctrine\Type;

use App\Domain\Core\Warning\WarningState;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Type;

final class WarningStateType extends Type
{
    public const NAME = 'warning_state';

    public function getSQLDeclaration(array $column, AbstractPlatform $platform) : string
    {
        return $platform->getVarcharTypeDeclarationSQL(['length' => 16]);
    }

    public function convertToPHPValue($value, AbstractPlatform $platform) : ?WarningState
    {
        if ($value === null || $value instanceof WarningState) {
            return $value;
        }

        // @phpstan-ignore-next-line
        return WarningState::from((string)$value);
    }

    public function convertToDatabaseValue($value, AbstractPlatform $platform) : ?string
    {
        if ($value === null) {
            return null;
        }

        // @phpstan-ignore-next-line
        return $value instanceof WarningState ? $value->value : (string)$value;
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
