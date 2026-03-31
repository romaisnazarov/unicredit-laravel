<?php

declare(strict_types=1);

namespace Tech\Various\Content\Repositories\Information;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Tech\Various\Content\Models\Information\Information;
use Tech\Various\Content\Platform\Filters\InformationFilter;

final readonly class InformationRepository
{
    public function __construct(
        private Information $model
    ) {
    }

    public function getAll(): Collection
    {
        return $this->model::query()
            ->select(['id', 'title'])
            ->get();
    }

    /**
     * @return LengthAwarePaginator<Information>
     */
    public function platformPaginate(): LengthAwarePaginator
    {
        return $this->model::filtersApply([InformationFilter::class])
            ->defaultSort('created_at', 'asc')
            ->paginate();
    }

    public function saveFromPlatform(?Information $model, array $data): Information
    {
        if ($model) {
            $model->fill($data)->save();
        } else {
            $model = $this->model::create($data);
        }

        return $model;
    }

    public function delete(string|Information $item): mixed
    {
        if ($item instanceof Information) {
            return $item->delete();
        }

        return $this->model::whereId($item)->delete();
    }

    public function getById(string $id): Information
    {
        return $this->model::query()
            ->where('id', $id)
            ->with('sorts.tab.tod', 'sorts.tab.items')
            ->first();
    }

    public function getNew(): Information
    {
        return $this->model::create();
    }
}
