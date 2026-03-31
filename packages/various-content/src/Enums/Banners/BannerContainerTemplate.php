<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\Banners;

enum BannerContainerTemplate: string
{
    case BASE = 'base';
    case APP = 'app';
    case VIDEO = 'video';

    public function template(): string
    {
        return match ($this) {
            self::BASE => 'various-content::chunks.banners.container.base',
            self::APP => 'various-content::chunks.banners.container.app',
            self::VIDEO => 'various-content::chunks.banners.container.video',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::BASE => 'Широкий в контейнер (можно добавить иконку/qr/лого)',
            self::APP => 'Карточка с приложениями',
            self::VIDEO => 'Широкий с видео',
        };
    }
}
