<?php

declare(strict_types=1);

namespace Tech\Monitor\Enums;

enum ServerCommandEnum: int
{
    case ARTISAN_OPTIMIZE_CLEAR = 1;
    case ARTISAN_CACHE_CLEAR_CUSTOM = 2;
    case ARTISAN_CONFIG_CACHE = 3;
    case ARTISAN_CONFIG_CLEAR = 4;
    case SITE_MAP_GENERATE = 5;
    case SEARCH_REINDEX = 6;

    public function name(): string
    {
        return match ($this) {
            self::ARTISAN_OPTIMIZE_CLEAR => __('Очистить boot кэш'),
            self::ARTISAN_CACHE_CLEAR_CUSTOM => __('Очистить кэш приложения'),
            self::ARTISAN_CONFIG_CACHE => __('Добавить конфиг в кэш'),
            self::ARTISAN_CONFIG_CLEAR => __('Очистить кэш конфига'),
            self::SITE_MAP_GENERATE => __('Сгенерировать sitemap'),
            self::SEARCH_REINDEX => __('Запустить переиндексацию поисковых данных')
        };
    }

    public function rawCommand(): string
    {
        return match ($this) {
            self::ARTISAN_OPTIMIZE_CLEAR => 'php artisan optimize:clear',
            self::ARTISAN_CACHE_CLEAR_CUSTOM => 'php artisan cache:clear:custom',
            self::ARTISAN_CONFIG_CLEAR => 'php artisan config:clear',
            self::ARTISAN_CONFIG_CACHE => 'php artisan config:cache',
            self::SITE_MAP_GENERATE => 'php artisan sitemap:generate',
            self::SEARCH_REINDEX => 'php artisan search:reindex',
        };
    }
}
