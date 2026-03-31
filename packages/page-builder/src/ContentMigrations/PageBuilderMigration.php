<?php

declare(strict_types=1);

namespace Tech\Page\Builder\ContentMigrations;

use Tech\Migrator\Services\AbstractMigrate;
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;
use Tech\Page\Builder\Model\PageBuilders\PageBuilderTranslation;
use Exception;

final class PageBuilderMigration extends AbstractMigrate
{
    public function __construct(
        protected PageBuilder $page,
        protected PageBuilderTranslation $pageTranslation,
    ) {
    }

    public static function slug(): string
    {
        return 'page-builder';
    }

    /**
     * @param array<string, mixed>|null $params
     * @return array{items: array<string, mixed>, languages: array<string, mixed>}
     */
    public function createData(?array $params = null): array
    {
        $query = $this->page::query()
            ->select([
                'id',
                'sort',
                'active',
                'url_pattern',
                'parent_id',
                'site_section_type_id',
                'search_index',
                'route_name',
                'hide_through',
                'hide_navigation',
                'hide_from_search',
                'version_data',
                'copy_id',
                'is_draft_version',
                '_lft',
                '_rgt'
            ])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('id', $params['params']))
            ->orderByRaw('CASE WHEN copy_id IS NULL THEN 0 ELSE 1 END')
            ->orderBy('_lft'); // Затем по left

        // Если переданы конкретные ID, получаем все запрошенные страницы без построения дерева
        // Если ID не переданы, строим дерево для экспорта всех страниц
        $items = !empty($params['params'])
            ? $query->get()
            : $query->get()->toFlatTree();

        $translations = $this->pageTranslation->query()
            ->select([
                'title',
                'description',
                'page_builder_id',
                'locale',
                'navigation_name',
                'admin_title'
            ])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('page_builder_id', $params['params']))
            ->get();

        return [
            'items' => $items->toArray(),
            'languages' => $translations->toArray(),
        ];
    }

    /**
     * @param array<string, mixed>|null $data
     */
    public function up(?array $data = null, bool $withDependency = false): bool
    {
        // Если переданы данные - используем новую логику для миграций с теста
        if ($withDependency) {
            return $this->upWithDependencyResolution($data);
        }

        // Старая логика для обычных миграций
        return $this->upDefault($data);
    }

    /**
     * Новая логика с разрешением зависимостей для миграций с теста
     */
    protected function upWithDependencyResolution(array $data): bool
    {
        $items = collect($data['items'])->sortBy(static function ($item) {
            return isset($item['copy_id']) ? 1 : 0; // 0 - без copy_id, 1 - с copy_id
        });

        $itemsId = $items->pluck('id')->toArray();
        $itemsIdDb = $this->page->query()
            ->select(['id'])
            ->whereIn('id', $itemsId)
            ->get()
            ->pluck('id')
            ->toArray();

        $itemModel = $this->page;

        // Объявляем переменную заранее
        $ensureParentExists = null;

        // Функция для проверки и создания родительской страницы если нужно
        $ensureParentExists = static function ($parentId, $allItems) use ($itemModel, &$itemsIdDb, &$ensureParentExists): void {
            // Если parent_id не указан или уже есть в БД - ничего не делаем
            if (!$parentId || in_array($parentId, $itemsIdDb)) {
                return;
            }

            // Ищем родителя в данных миграции
            $parentData = $allItems->firstWhere('id', $parentId);
            if ($parentData) {
                // Сначала рекурсивно создаем родителя родителя (если нужно)
                if (!empty($parentData['parent_id'])) {
                    $ensureParentExists($parentData['parent_id'], $allItems);
                }

                // Потом создаем текущего родителя
                $parentModel = new $itemModel();
                $parentModel = $parentModel->mergeFillable(['id']);
                $parentModel->fill($parentData)->save();

                // Добавляем в список существующих
                $itemsIdDb[] = $parentId;
            } else {
                throw new Exception("Parent page with id {$parentId} not found in migration data");
            }
        };

        // Обрабатываем элементы с проверкой зависимостей
        $items->each(static function (array $item) use ($itemModel, &$itemsIdDb, $ensureParentExists, $items): void {
            // Проверяем и создаем родительскую страницу если нужно
            if (!empty($item['parent_id'])) {
                $ensureParentExists($item['parent_id'], $items);
            }

            if (!in_array($item['id'], $itemsIdDb)) {
                $model = new $itemModel();
                $model = $model->mergeFillable(['id']);
                $model->fill($item)->save();
                // Добавляем созданную страницу в список существующих
                $itemsIdDb[] = $item['id'];
            } else {
                $id = $item['id'];
                unset($item['id']);
                $itemModel::where('id', $id)->update($item);
            }
        });

        if (!array_key_exists('languages', $data)) {
            return true;
        }

        $languages = collect($data['languages']);
        $languages->each(function (array $item): void {
            $locale = $item['locale'];
            $sectionId = $item['page_builder_id'];
            unset($item['locale'], $item['page_builder_id']);
            $this->pageTranslation::updateOrCreate([
                'locale' => $locale,
                'page_builder_id' => $sectionId,
            ], $item);
        });

        return true;
    }

    /**
     * Старая логика для обычных миграций
     */
    protected function upDefault($data): bool
    {
        $items = collect($data['items']);

        $itemsId = $items->pluck('id')->toArray();
        $itemsIdDb = $this->page->query()
            ->select(['id'])
            ->whereIn('id', $itemsId)
            ->get()
            ->pluck('id')
            ->toArray();
        $itemModel = $this->page;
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

        if (!array_key_exists('languages', $data)) {
            return true;
        }

        $languages = collect($data['languages']);
        $languages->each(function (array $item): void {
            $locale = $item['locale'];
            $sectionId = $item['page_builder_id'];
            unset($item['locale'], $item['page_builder_id']);
            $this->pageTranslation::updateOrCreate([
                'locale' => $locale,
                'page_builder_id' => $sectionId,
            ], $item);
        });

        return true;
    }

    /**
     * @param array<string, mixed>|null $data
     */
    public function down(?array $data = null): bool
    {
        return true;
    }
}
