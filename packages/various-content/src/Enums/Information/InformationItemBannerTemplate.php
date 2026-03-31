<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\Information;

enum InformationItemBannerTemplate: string
{
    case BANNER_BASE = 'banner_base';

    public function template(): string
    {
        return match ($this) {
            self::BANNER_BASE => 'various-content::chunks.information.types.banners.banner',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::BANNER_BASE => 'Баннер основной',
        };
    }
}
