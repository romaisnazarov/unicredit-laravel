<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\Banners;

use BackedEnum;

enum BannerListViewTemplate: string
{
    case BIG_CARDS = 'big-cards';
    case BASE_CARDS = 'base-cards';
    case SLIDER = 'slider';
    case TABS = 'tabs';
    case TABS_TITLE = 'tabs-title';

    public function template(): string
    {
        return match ($this) {
            self::BIG_CARDS => 'various-content::components.banner-list.big-cards',
            self::BASE_CARDS => 'various-content::components.banner-list.base-cards',
            self::SLIDER => 'various-content::components.banner-list.slider',
            self::TABS => 'various-content::components.banner-list.tabs',
            self::TABS_TITLE => 'various-content::components.banner-list.tabs-title',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::BIG_CARDS => 'Большие карточки',
            self::BASE_CARDS => 'Базовые карточки',
            self::SLIDER => 'Слайдер',
            self::TABS => 'Табы',
            self::TABS_TITLE => 'Табы с общим заголовком',
        };
    }

    public function maxCount(): int
    {
        return match ($this) {
            self::BIG_CARDS => 2,
            self::TABS => 4,
            default => 100
        };
    }

    /**
     * @return class-string<BackedEnum>|null
     */
    public function cardTemplateEnum(): ?string
    {
        return match ($this) {
            self::BIG_CARDS => BannerBigCardTemplate::class,
            self::BASE_CARDS => BannerCardTemplate::class,
            self::TABS => BannerContainerTemplate::class,
            default => null
        };
    }
}
