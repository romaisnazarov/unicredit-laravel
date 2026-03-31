<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\Banners;

enum BannerSizeTemplate: string
{
    case DEFAULT = 'default';
    case BIG = 'big';

    public function name(): string
    {
        return match ($this) {
            self::DEFAULT => 'По умолчанию',
            self::BIG => 'Большой',
        };
    }

    public function isBig(): bool
    {
        return $this === self::BIG;
    }
}
