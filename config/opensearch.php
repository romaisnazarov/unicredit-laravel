<?php

declare(strict_types=1);

return [
    'hosts' => env('OS_HOSTS', 'http://opensearch:9200'),
    'global_search_models' => [
        Tech\Various\Content\Models\Documents\Document::class,
        Tech\Various\Content\Models\News\News::class,
        Tech\Page\Builder\Model\PageBuilders\PageBuilder::class,
    ]
];
