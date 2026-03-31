<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums;

enum OfferType: int
{
    case IMAGE = 1;
    case WITHOUT_IMAGE = 2;

    public function name(): string
    {
        return match ($this) {
            self::IMAGE => 'С баннером',
            self::WITHOUT_IMAGE => 'Без баннера',
        };
    }
}
