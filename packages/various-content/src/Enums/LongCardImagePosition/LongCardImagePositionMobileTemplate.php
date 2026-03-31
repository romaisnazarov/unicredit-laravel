<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\LongCardImagePosition;

enum LongCardImagePositionMobileTemplate: string
{
    case TOP = 'top';
    case BOTTOM = 'bottom';

    public function name(): string
    {
        return match ($this) {
            self::TOP => 'Сверху',
            self::BOTTOM => 'Снизу',
        };
    }

    public function isTop(): bool
    {
        return $this === self::TOP;
    }

    public function isBottom(): bool
    {
        return $this === self::BOTTOM;
    }
}
