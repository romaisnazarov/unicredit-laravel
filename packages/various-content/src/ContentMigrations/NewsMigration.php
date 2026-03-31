<?php

declare(strict_types=1);

namespace Tech\Various\Content\ContentMigrations;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Tech\Migrator\Services\BaseMigration;
use Tech\Various\Content\Models\News\News;
use Tech\Various\Content\Models\News\NewsTranslation;

final class NewsMigration extends BaseMigration
{
    protected array $fieldsTranslation = [
        'title',
        'short_description',
        'description',
        'date',
        'news_id',
        'content',
        'locale'
    ];

    public function __construct()
    {
        $model = app(News::class);
        $modelTranslation = app(NewsTranslation::class);
        parent::__construct($model, $modelTranslation, 'news_id');
    }

    public static function slug(): string
    {
        return 'news';
    }

    protected function changeEntityTranslationData(Collection $data): Collection
    {
        return $data->map(function (NewsTranslation $newsTranslation) {
            $entity = $newsTranslation->only($this->fieldsTranslation);

            /**
             * @var Carbon $date
             * */
            $date = $entity['date'];
            $entity['date'] = $date->toIso8601String();

            return $entity;
        });
    }

    public function createData(?array $params = null): array
    {
        $res = parent::createData($params);
        $res['languages'] = $res['translations'];
        unset($res['translations']);
        return $res;
    }

    protected function preUp(?array $data = null): ?array
    {
        if (!isset($data['languages'])) {
            return $data;
        }

        $data['translations'] = $data['languages'];
        unset($data['languages']);
        return $data;
    }
}
