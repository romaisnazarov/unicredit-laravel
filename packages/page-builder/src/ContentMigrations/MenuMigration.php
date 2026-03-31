<?php

declare(strict_types=1);

namespace Tech\Page\Builder\ContentMigrations;

use Tech\Migrator\Services\AbstractMigrate;
use Tech\Page\Builder\Model\Menu\Menu;
use Tech\Page\Builder\Model\Menu\MenuTranslation;

final class MenuMigration extends AbstractMigrate
{
    public function __construct(
        protected Menu $menu,
        protected MenuTranslation $menuTranslation
    ) {
    }

    public static function slug(): string
    {
        return 'menu';
    }

    public function version(): string
    {
        return '0.0.2';
    }

    public function createData(?array $params = null): array
    {
        $filterIds = $params['params'] ?? [];
        $menuTypeIds = [];
        $ids = [];
        if (!empty($filterIds)) {
            if (reset($filterIds) === 'type') {
                $menuTypeIds = array_slice($filterIds, 1);
            } else {
                $ids = $filterIds;
            }
        }

        $items = $this->menu::query()
            ->select(['id', 'active', 'sort', 'url', 'menu_type_id', 'parent_id', 'icon', 'cnt_columns', 'in_column', 'is_link', 'is_bold', 'target_blank', 'page_builder_id'])
            ->when(!empty($menuTypeIds), static fn ($q) => $q->whereIn('menu_type_id', $menuTypeIds))
            ->when(!empty($ids), static fn ($q) => $q->whereIn('id', $ids))
            ->get();

        $translations = $this->menuTranslation->query()
            ->select(['title', 'locale', 'menu_id'])
            ->whereIn('menu_id', $items->pluck('id'))
            ->get();

        return [
            'items' => $items->toArray(),
            'translations' => $translations->toArray()
        ];
    }

    public function up(?array $data = null): bool
    {
        $v = $data['version'] ?? parent::version();
        return match ($v) {
            '0.0.2' => $this->up_v002($data),
            default => $this->up_v001($data)
        };
    }

    public function down(?array $data = null): bool
    {
        return true;
    }

    protected function up_v002(?array $data = null): bool
    {
        $items = collect($data['items']);
        $translations = collect($data['translations']);

        $itemsId = $items->pluck('id')->toArray();
        $itemsIdDb = $this->menu->query()->select(['id'])->whereIn('id', $itemsId)->get()->pluck('id')->toArray();

        $processedIds = [];

        $processMenuItem = function ($itemId, $allItems) use (&$processMenuItem, $itemsIdDb, &$processedIds): void {
            if (in_array($itemId, $processedIds)) {
                return;
            }

            $item = $allItems->firstWhere('id', $itemId);
            if (!$item) {
                return;
            }

            if (!empty($item['parent_id']) && !in_array($item['parent_id'], $processedIds)) {
                $processMenuItem($item['parent_id'], $allItems);
            }

            if (!in_array($item['id'], $itemsIdDb)) {
                $this->menu::create($item);
            } else {
                $id = $item['id'];
                $itemData = $item;
                unset($itemData['parent_id']);
                $this->menu::query()->where('id', $id)->update($itemData);
            }

            $processedIds[] = $itemId;
        };

        $items->each(static function ($item) use ($processMenuItem, $items, &$processedIds): void {
            if (!in_array($item['id'], $processedIds)) {
                $processMenuItem($item['id'], $items);
            }
        });

        $translations->map(function ($t): void {
            $this->menuTranslation::query()->updateOrCreate([
                'menu_id' => $t['menu_id'],
                'locale' => $t['locale']
            ], $t);
        });

        return true;
    }

    protected function up_v001(?array $data = null): bool
    {
        $items = collect($data['items']);
        $translations = collect($data['translations']);

        $itemsId = $items->pluck('id')->toArray();
        $itemsIdDb = $this->menu->query()->select(['id'])->whereIn('id', $itemsId)->get()->pluck('id')->toArray();
        $itemsCreate = $items->whereNotIn('id', $itemsIdDb);

        $itemsCreateTranslations = $translations->whereNotIn('menu_id', $itemsIdDb);

        $out = [];

        $this->get_children($itemsCreate->toArray(), $out, null);

        foreach ($out as $item) {
            $this->menu::create($item);
        }

        $this->menuTranslation::insert($itemsCreateTranslations->toArray());
        return true;
    }

    private function get_children($in, &$out, $parent): void
    {
        foreach ($in as $item) {
            if ($parent === $item["parent_id"]) {
                $out[] = $item;
                $this->get_children($in, $out[count($out) - 1]["children"], $item["id"]);
            }
        }
    }
}
