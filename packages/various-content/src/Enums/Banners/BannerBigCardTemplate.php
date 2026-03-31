<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\Banners;

enum BannerBigCardTemplate: string
{
    case SOLID = 'solid';
    case SPLIT = 'split';
    case APP = 'app';

    public function template(): string
    {
        return match ($this) {
            self::SOLID => 'various-content::chunks.banners.big-cards.solid',
            self::SPLIT => 'various-content::chunks.banners.big-cards.split',
            self::APP => 'various-content::chunks.banners.big-cards.app',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::SOLID => 'Сплошная (Изображение на весь размер карточки, кнопка поверх)',
            self::SPLIT => 'Раздельная (Изображение отдельно от заголовка и кнопки)',
            self::APP => 'Карточка с приложениями',
        };
    }
}
