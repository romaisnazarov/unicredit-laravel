<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\Banners;

enum BannerViewTemplate: string
{
    case BASE = 'base';
    case HERO = 'hero';
    case FULLSCREEN_APP = 'fullscreen_app';
    case APP = 'app';
    case BY_CONTAINER_WITH_SIMPLE_BULLETS = 'container_with_simple_bullets';
    case LOUPE = 'loupe';

    case VIDEO = 'video';

    case NOT_LINE = 'not_line';

    public function template(): string
    {
        return match ($this) {
            self::FULLSCREEN_APP => 'various-content::components.banner.fullscreen_app',
            self::APP => 'various-content::components.banner.app',
            self::HERO => 'various-content::components.banner.hero',
            self::BASE => 'various-content::components.banner.base',
            self::BY_CONTAINER_WITH_SIMPLE_BULLETS => 'various-content::components.banner.container_with_simple_bullets',
            self::LOUPE => 'various-content::components.banner.loupe',
            self::VIDEO => 'various-content::components.banner.video',
            self::NOT_LINE => 'various-content::components.banner.base_not_line',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::BASE => 'Широкий в контейнер (можно добавить иконку/qr/лого)',
            self::NOT_LINE => 'Широкий в контейнер без линии(можно добавить иконку/qr/лого)',
            self::HERO => 'Hero (перед хлебными крошками)',
            self::FULLSCREEN_APP => 'Вся ширина (приложения)',
            self::APP => 'В контейнер (приложения)',
            self::BY_CONTAINER_WITH_SIMPLE_BULLETS => 'Широкий в контейнер с буллетами',
            self::LOUPE => 'С лупой',
            self::VIDEO => 'С видео',
        };
    }

    public static function isAppTemplate(?self $template): bool
    {
        return $template === self::FULLSCREEN_APP || $template === self::APP;
    }

    public static function isHeroTemplate(?self $template): bool
    {
        return $template === self::HERO;
    }

    public static function byContainerWithSimpleBullets(?self $template): bool
    {
        return $template === self::BY_CONTAINER_WITH_SIMPLE_BULLETS;
    }

    public static function hasGradient(?self $template): bool
    {
        return in_array($template, [
            self::HERO,
            self::APP,
            self::BASE,
        ]);
    }

    public function gradient(): string
    {
        return match ($this) {
            self::HERO => 'banner-background_gradient',
            self::APP, self::BASE => 'card-banner_gradient',
            default => '',
        };
    }
}
