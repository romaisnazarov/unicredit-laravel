<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\Banners;

enum BannerHeroTypeTemplate: string
{
    case HERO_H1 = 'hero_h1';
    case H1 = 'h1';
    case H2 = 'h2';

    public function template(): string
    {
        return match ($this) {
            self::HERO_H1 => 'various-content::chunks.banners.hero.hero_h1',
            self::H1 => 'various-content::chunks.banners.hero.h1',
            self::H2 => 'various-content::chunks.banners.hero.h2',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::HERO_H1 => 'Для главной страницы - Hero H1 (с кнопкой)',
            self::H1 => 'Для внутренних страниц - Banner H1 (без кнопки)',
            self::H2 => 'Для внутренних страниц - Banner H2 (с кнопкой)',
        };
    }
}
