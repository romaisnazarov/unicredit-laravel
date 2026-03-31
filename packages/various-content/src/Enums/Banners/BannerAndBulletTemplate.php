<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\Banners;

enum BannerAndBulletTemplate: string
{
    case BANNER_AND_BULLETS = 'banner_and_bullets';

    public function template(): string
    {
        return match ($this) {
            //todo: refactor template
            self::BANNER_AND_BULLETS => 'various-content::components.banner-and-bullets.about_bank',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::BANNER_AND_BULLETS => 'Баннер и буллеты',
        };
    }
}
