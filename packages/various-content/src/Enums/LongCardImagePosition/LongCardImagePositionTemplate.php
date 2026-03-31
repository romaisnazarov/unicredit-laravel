<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\LongCardImagePosition;

enum LongCardImagePositionTemplate: string
{
    case RIGHT = 'right';
    case LEFT = 'left';

    public function name(): string
    {
        return match ($this) {
            self::LEFT => 'Слева',
            self::RIGHT => 'Справа',
        };
    }

    public function isLeft(): bool
    {
        return $this === self::LEFT;
    }

    public function isRight(): bool
    {
        return $this === self::RIGHT;
    }
}
