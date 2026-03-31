<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\News;

enum NewsTagColorEnum: string
{
    case BLUE = 'blue';
    case GREEN = 'green';
    case ORANGE = 'orange';
    case RED = 'red';

    public function class(): string
    {
        return match ($this) {
            self::BLUE => 'tag_blue',
            self::GREEN => 'tag_green',
            self::ORANGE => 'tag_orange',
            self::RED => 'tag_red',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::BLUE => 'Синий',
            self::GREEN => 'Зеленый',
            self::ORANGE => 'Оранжевый',
            self::RED => 'Красный',
        };
    }
}
