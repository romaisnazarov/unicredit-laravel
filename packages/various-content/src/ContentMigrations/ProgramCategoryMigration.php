<?php

declare(strict_types=1);

namespace Tech\Various\Content\ContentMigrations;

use Tech\Migrator\Services\AbstractMigrate;
use Tech\Various\Content\Models\Programs\ProgramCategories;
use Tech\Various\Content\Models\Programs\ProgramCategoriesTranslation;

final class ProgramCategoryMigration extends AbstractMigrate
{
    public function __construct(
        protected ProgramCategories $category,
        protected ProgramCategoriesTranslation $categoryTranslation,
    ) {
    }

    public static function slug(): string
    {
        return 'program-category';
    }

    public function createData(?array $params = null): array
    {
        $items = $this->category::query()
            ->select(['id', 'active', 'sort'])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('id', $params['params']))
            ->get();

        $translations = $this->categoryTranslation::query()
            ->select(['id','title', 'program_categories_id', 'locale'])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('program_categories_id', $params['params']))
            ->get();

        return [
            'items' => $items->toArray(),
            'translations' => $translations->toArray(),
        ];
    }

    public function up(?array $data = null): bool
    {
        $items = collect($data['items']);
        $translations = collect($data['translations']);

        $itemsId = $items->pluck('id')->toArray();
        $itemsIdDb = $this->category->query()->select(['id'])->whereIn('id', $itemsId)->get()->pluck('id')->toArray();
        $itemsCreate = $items->whereNotIn('id', $itemsIdDb);
        $itemsCreateLanguages = $translations->whereNotIn('program_categories_id', $itemsIdDb);

        foreach ($itemsCreate->toArray() as $item) {
            $this->category::create($item);
        }

        foreach ($itemsCreateLanguages->toArray() as $itemLang) {
            $this->categoryTranslation::create($itemLang);
        }

        return true;
    }

    public function down(?array $data = null): bool
    {
        return true;
    }
}
