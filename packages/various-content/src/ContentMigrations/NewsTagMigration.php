<?php

declare(strict_types=1);

namespace Tech\Various\Content\ContentMigrations;

use Tech\Migrator\Services\AbstractMigrate;
use Tech\Various\Content\Models\News\NewsTag;
use Tech\Various\Content\Models\News\NewsTagTranslation;

final class NewsTagMigration extends AbstractMigrate
{
    public function __construct(
        private readonly NewsTag $model,
        private readonly NewsTagTranslation $modelTranslation,
    ) {
    }

    public static function slug(): string
    {
        return 'news-tag';
    }

    public function createData(?array $params = null): array
    {
        $items = $this->model::query()
            ->select(['id', 'active', 'sort', 'color'])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('id', $params['params']))
            ->get();

        $translations = $this->modelTranslation::query()
            ->select(['id','title', 'news_tag_id', 'locale'])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('news_tag_id', $params['params']))
            ->get();

        return [
            'items' => $items->toArray(),
            'translations' => $translations->toArray(),
        ];
    }

    public function up(?array $data = null): bool
    {
        $items = collect($data['items']);
        $itemsId = $items->pluck('id')->toArray();
        $itemsIdDb = $this->model->query()
            ->select(['id'])
            ->whereIn('id', $itemsId)
            ->get()
            ->pluck('id')
            ->toArray();

        $itemModel = $this->model;
        $items->each(static function (array $item) use ($itemModel, $itemsIdDb): void {
            if (!in_array($item['id'], $itemsIdDb)) {
                $model = new $itemModel();
                $model = $model->mergeFillable(['id']);
                $model->fill($item)->save();
            } else {
                $id = $item['id'];
                unset($item['id']);
                $itemModel::where('id', $id)->update($item);
            }
        });

        if (!array_key_exists('translations', $data)) {
            return true;
        }

        $translations = collect($data['translations']);
        $translations->each(function (array $item): void {
            $locale = $item['locale'];
            $sectionId = $item['news_tag_id'];
            unset($item['locale'], $item['news_tag_id']);
            $this->modelTranslation::updateOrCreate([
                'locale' => $locale,
                'news_tag_id' => $sectionId,
            ], $item);
        });

        return true;
    }

    public function down(?array $data = null): bool
    {
        return true;
    }
}
