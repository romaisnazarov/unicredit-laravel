<?php

declare(strict_types=1);

namespace Tech\Various\Content\ContentMigrations;

use Tech\Migrator\Services\AbstractMigrate;
use Tech\Various\Content\Models\Information\InformationTabSort;

class InformationTabSortMigration extends AbstractMigrate
{
    public function __construct(
        protected InformationTabSort $model,
    ) {
    }

    public static function slug(): string
    {
        return 'information-tab-sort';
    }

    public function createData(?array $params = null): array
    {
        $category = $this->model::query()
            ->select([
                'id', 'information_id', 'information_tab_id', 'sort', 'active'
            ])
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
