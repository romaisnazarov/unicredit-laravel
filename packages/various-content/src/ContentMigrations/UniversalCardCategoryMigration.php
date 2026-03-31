<?php

declare(strict_types=1);

namespace Tech\Various\Content\ContentMigrations;

use Tech\Migrator\Services\AbstractMigrate;
use Tech\Various\Content\Models\UniversalCards\UniversalCardSectionCategory;

class UniversalCardCategoryMigration extends AbstractMigrate
{
    public function __construct(
        protected UniversalCardSectionCategory $model,
    ) {
    }

    public static function slug(): string
    {
        return 'universal-card-category';
    }

    public function createData(?array $params = null): array
    {
        $category = $this->model::query()
            ->select(['id', 'title'])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('id', $params['params']))
            ->get();

        return  [
            'items' => $category->toArray()
        ];
    }

    public function up(?array $data = null): bool
    {
        $items = collect($data['items']);

        $itemsId = $items->pluck('id')->toArray();
        $itemsIdDb = $this->model->query()->select(['id'])->whereIn('id', $itemsId)->get()->pluck('id')->toArray();

        $itemsCreate = $items->whereNotIn('id', $itemsIdDb);
        $itemsUpdate = $items->whereIn('id', $itemsIdDb);

        $this->model::insert($itemsCreate->toArray());

        foreach ($itemsUpdate->toArray() as $item) {
            $this->model::query()->where('id', $item['id'])->update($item);
        }

        return true;
    }

    public function down(?array $data = null): bool
    {
        return true;
    }
}
