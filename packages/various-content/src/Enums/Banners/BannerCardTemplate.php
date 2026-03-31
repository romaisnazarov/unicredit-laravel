<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\Banners;

enum BannerCardTemplate: string
{
    case SOLID = 'solid';

    case SOLID_SMALL = 'solid_small';
    case SOLID_SMALL_WITH_BUTTON = 'solid_small_with_button';
    case SPLIT = 'split';
    case SPLIT_BIG = 'split_big';
    case APP = 'app';
    case SOLID_BIG = 'solid_big';
    case SOLID_HIGH = 'solid_high';

    public function template(): string
    {
        return match ($this) {
            self::SOLID => 'various-content::chunks.banners.base-cards.solid',
            self::SOLID_SMALL => 'various-content::chunks.banners.big-cards.solid_small',
            self::SOLID_SMALL_WITH_BUTTON => 'various-content::chunks.banners.big-cards.solid_small_with_button',
            self::SOLID_HIGH => 'various-content::chunks.banners.base-cards.solid_high',
            self::SPLIT => 'various-content::chunks.banners.base-cards.split',
            self::SPLIT_BIG => 'various-content::chunks.banners.base-cards.split_big',
            self::APP => 'various-content::chunks.banners.base-cards.app',
            self::SOLID_BIG => 'various-content::chunks.banners.base-cards.solid_big',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::SOLID => 'Сплошная (Изображение на весь размер карточки, кнопка поверх)',
            self::SOLID_SMALL => 'Сплошная уменьшенная (Изображение на весь размер карточки, ссылка поверх)',
            self::SOLID_SMALL_WITH_BUTTON => 'Сплошная уменьшенная с кнопкой (Изображение на весь размер карточки, кнопка поверх)',
            self::SOLID_HIGH => 'Сплошная увеличенная (Изображение на весь размер карточки, кнопка поверх)',
            self::SPLIT => 'Раздельная узкая (Изображение отдельно от заголовка и кнопки)',
            self::SPLIT_BIG => 'Раздельная большая (Изображение отдельно от заголовка и кнопки)',
            self::APP => 'Карточка с приложениями',
            self::SOLID_BIG => 'Сплошная большего размера',
        };
    }
}
