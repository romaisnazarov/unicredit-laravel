<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Enums;

enum LocationType: int
{
    case ATM = 1;
    case BRANCH = 2;

    public static function isBranch(int $type): bool
    {
        return $type === self::BRANCH->value;
    }

    public static function isAtm(int $type): bool
    {
        return $type === self::ATM->value;
    }
}
