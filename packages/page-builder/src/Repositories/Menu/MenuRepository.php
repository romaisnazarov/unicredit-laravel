<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Repositories\Menu;

use DB;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\Relation;
use Tech\History\Repositories\Contracts\FireHistoryContract;
use Tech\Page\Builder\Model\Menu\Menu;
use Throwable;

final class MenuRepository implements FireHistoryContract
{
    public const string ENTITY_NAME = 'menu';

    public function __construct(
        private readonly Menu $model
    ) {
    }

    /**
     * @param list<string> $typesId
     */
    public function getByTypesId(array $typesId): Collection
    {
        return $this->model->query()
            ->with(['translation_or_default', 'pageBuilder'])
            ->select(['id', 'url', 'page_builder_id', '_lft', '_rgt', 'parent_id', 'menu_type_id', 'icon', 'sort', 'cnt_columns', 'in_column', 'is_link', 'is_bold', 'target_blank'])
            ->whereIn('menu_type_id', $typesId)
            ->where('active', true)
            ->orderBy('sort')
            ->get();
    }

    /**
     * @return Collection<int, Menu>
     */
    public function getByParentIdTypeId(?string $parentId, string $typeId): Collection
    {
        return $this->model::query()->with(['translation_or_default'])->where('parent_id', $parentId)->where('menu_type_id', $typeId)->orderBy('sort')->orderBy('updated_at', 'desc')->get();
    }

    public function findFirstByIdTypeId(string $id, string $typeId): ?Menu
    {
        return $this->model::query()->with(['translation_or_default'])->where('id', $id)->where('menu_type_id', $typeId)->first();
    }

    /**
     * @return LengthAwarePaginator<Menu>
     */
    public function getPlatformPagination(): LengthAwarePaginator
    {
        return $this->model::query()->with(['translation_or_default'])->defaultSort('sort', 'asc')->paginate();
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed>|null $translation
     *
     * @throws Throwable
     */
    public function saveFromPlatform(Menu $model, array $data, array $translation = null): Menu
    {
        return DB::transaction(static function () use ($model, $data, $translation) {
            $model->fill($data)->save();
            if ($translation === null) {
                return $model;
            }

            if ($model->translation) {
                $model->translation()->update($translation);
            } else {
                $model->translation()->create($translation);
            }

            return $model;
        }, 2);
    }

    public function getModel(): Menu
    {
        return $this->model;
    }

    public function delete(string|Model $item): mixed
    {
        if ($item instanceof Model) {
            return $item->delete();
        }

        return $this->model::whereId($item)->delete();
    }

    public function getEntityName(): string
    {
        return self::ENTITY_NAME;
    }

    public function findRecordById(string $id): ?array
    {
        return $this->model::query()
            ->select(['id', 'active', 'sort', 'url', '_lft', '_rgt', 'parent_id', 'menu_type_id'])
            ->with(['translation' => static function (HasOne|Relation $query): void {
                $query->select(['id', 'title', 'menu_id', 'locale']);
            }])
            ->where('id', $id)
            ->first()
            ?->toArray();
    }
}
