<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums;

enum TabsType: string
{
    case ROW = 'row';
    case COLUMN = 'column';

    public static function default(): self
    {
        return self::ROW;
    }

    public static function isColumn(?string $value): bool
    {
        if ($value === null) {
            return false;
        }

        return self::tryFrom($value) === self::COLUMN;
    }

    public function name(): string
    {
        return match ($this) {
            self::ROW => 'В строку',
            self::COLUMN => 'В столбец',
        };
    }
}
