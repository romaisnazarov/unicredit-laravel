<?php

declare(strict_types=1);

namespace Tech\Various\Content\ContentMigrations;

use Illuminate\Support\Collection;
use Tech\Migrator\Services\BaseMigration;
use Tech\Various\Content\Models\News\NewsCategories;
use Tech\Various\Content\Models\News\NewsCategoriesTranslation;

final class NewsCategoryMigration extends BaseMigration
{
    protected array $fieldsTranslation = [
        'title',
        'news_categories_id',
        'locale'
    ];

    public function __construct()
    {
        $model = app(NewsCategories::class);
        $modelTranslation = app(NewsCategoriesTranslation::class);
        parent::__construct($model, $modelTranslation, 'news_categories_id');
    }

    public static function slug(): string
    {
        return 'news-categories';
    }

    protected function changeEntityTranslationData(Collection $data): Collection
    {
        return $data->map(fn (NewsCategoriesTranslation $newsTranslation) => $newsTranslation->only($this->fieldsTranslation));
    }
}
