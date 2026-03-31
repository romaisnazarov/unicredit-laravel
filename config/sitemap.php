<?php

declare(strict_types=1);

return [
    'dynamic_routes' => [
        'news' => [
            'model' => Tech\Various\Content\Models\News\News::class,
            'field' => 'slug',
            'repository_method' => 'getAllActiveRecordsForSitemap',
            'repository_class' => Tech\Various\Content\Repositories\News\NewsRepository::class,
        ],
    ],
    'enable_alternates' => env('ENABLE_ALTERNATES_FOR_SITEMAP', true),

    /**
     * Включить HTTP-проверку URL при генерации sitemap.
     * По умолчанию отключено, так как это очень медленно при большом количестве страниц.
     * Если включено, для каждой страницы будет выполнен HTTP-запрос для проверки доступности.
     */
    'validate_urls' => env('SITEMAP_VALIDATE_URLS', false),
];
