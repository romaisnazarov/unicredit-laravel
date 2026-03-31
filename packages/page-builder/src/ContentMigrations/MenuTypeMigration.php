<?php

declare(strict_types=1);

namespace Tech\Page\Builder\ContentMigrations;

use Tech\Migrator\Services\AbstractMigrate;
use Tech\Page\Builder\Model\Menu\MenuType;

final class MenuTypeMigration extends AbstractMigrate
{
    public function __construct(
        protected MenuType $menuType
    ) {
    }

    public static function slug(): string
    {
        return 'menu-type';
    }

    public function createData(?array $params = null): array
    {
        $items = $this->menuType::query()
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('id', $params['params']))
            ->select(['id', 'title', 'active', 'enable_icons', 'enable_cnt_columns'])
            ->get();

        return [
            'items' => $items->toArray()
        ];
    }

    public function up(?array $data = null): bool
    {
        $items = collect($data['items']);

        $itemsId = $items->pluck('id')->toArray();
        $itemsIdDb = $this->menuType->query()->select(['id'])->whereIn('id', $itemsId)->get()->pluck('id')->toArray();
        $itemsCreate = $items->whereNotIn('id', $itemsIdDb);
        $itemsUpdate = $items->whereIn('id', $itemsIdDb);

        $this->menuType::insert($itemsCreate->toArray());

        foreach ($itemsUpdate->toArray() as $item) {
            $this->menuType::query()->where('id', $item['id'])->update($item);
        }

        return true;
    }

    public function down(?array $data = null): bool
    {
        return true;
    }
}
