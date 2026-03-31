<?php

declare(strict_types=1);

namespace Tech\Various\Content\ContentMigrations;

use Tech\Migrator\Services\AbstractMigrate;
use Tech\Various\Content\Models\News\NewsNewsTag;

final class NewsNewsTagMigration extends AbstractMigrate
{
    public function __construct(
        protected NewsNewsTag $newsTagPivot
    ) {
    }

    public static function slug(): string
    {
        return 'news-news-tag';
    }

    public function createData(?array $params = null): array
    {
        $items = $this->newsTagPivot
            ->select([
                'news_id',
                'news_tag_id',
                'sort',
            ])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('id', $params['params']))
            ->get();

        return [
            'items' => $items->toArray()
        ];
    }

    public function up(?array $data = null): bool
    {
        foreach ($data['items'] as $item) {
            $this->newsTagPivot::query()->updateOrCreate([
                'news_id' => $item['news_id'],
                'news_tag_id' => $item['news_tag_id']
            ], $item);
        }

        return true;
    }

    public function down(?array $data = null): bool
    {
        return true;
    }
}
