<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Repositories\Menu;

use DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Tech\History\Repositories\Contracts\FireHistoryContract;
use Tech\Page\Builder\Model\Menu\MenuType;
use Throwable;

final class MenuTypeRepository implements FireHistoryContract
{
    public const string ENTITY_NAME = 'menu_type';

    public function __construct(private MenuType $model)
    {
    }

    public function findById(string $id): ?MenuType
    {
        return $this->model::query()->select(['id', 'title', 'enable_icons', 'enable_cnt_columns'])->where('id', $id)->first();
    }

    /**
     * @param array<int, bool|float|int|string|null> $select
     * @return Collection<int, MenuType>
     */
    public function getAll(array $select = ['*']): Collection
    {
        return $this->model::query()->select($select)->get();
    }

    /**
     * @return LengthAwarePaginator<MenuType>
     */
    public function platformPaginate(): LengthAwarePaginator
    {
        return $this->model::query()
            ->with(['page_builders.page.translations' => static function ($query): void {
                $query->where('locale', 'ru');
            }])
            ->defaultSort('updated_at', 'desc')
            ->paginate();
    }

    /**
     * @param array<string, mixed> $data
     *
     * @throws Throwable
     */
    public function saveFromPlatform(MenuType $model, array $data): MenuType
    {
        return DB::transaction(static function () use ($model, $data) {
            $model->fill($data)->save();
            return $model;
        }, 2);
    }

    public function delete(string|MenuType $item): mixed
    {
        if ($item instanceof MenuType) {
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
        return $this->model::query()->select(['id', 'title', 'active'])
            ->where('id', $id)
            ->first()
            ?->toArray();
    }
}
