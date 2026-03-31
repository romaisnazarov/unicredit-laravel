<?php

declare(strict_types=1);

namespace Tech\Various\Content\Repositories\UniversalCards;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Tech\Various\Content\Models\UniversalCards\UniversalCardSectionCategory;
use Tech\Various\Content\Platform\Filters\UniversalCardTypeFilter;

final readonly class UniversalCardCategoryRepository
{
    public function __construct(
        private UniversalCardSectionCategory $model
    ) {
    }

    public function getAll(array $fields = ['*']): Collection
    {
        return $this->model::query()
            ->select($fields)
            ->get();
    }

    public function platformPaginate(): LengthAwarePaginator
    {
        return $this->model::filtersApply([UniversalCardTypeFilter::class])
            ->defaultSort('created_at', 'desc')
            ->paginate();
    }

    public function saveFromPlatform(UniversalCardSectionCategory $model, array $data): UniversalCardSectionCategory
    {
        $model->fill($data)->save();
        return $model;
    }

    public function delete(string|UniversalCardSectionCategory $item): mixed
    {
        if ($item instanceof UniversalCardSectionCategory) {
            return $item->delete();
        }

        return $this->model::query()->whereId($item)->delete();
    }
    public function getById(array $id): Collection
    {
        return $this->model::query()
            ->select(['id', 'title'])
            ->with(['cards' => static fn ($q) => $q->with('tod')->orderBy('sort')])
            ->whereIn('id', $id)
            ->get();
    }
}
