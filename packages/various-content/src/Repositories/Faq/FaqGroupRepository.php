<?php

declare(strict_types=1);

namespace Tech\Various\Content\Repositories\Faq;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Tech\Various\Content\Models\Faq\FaqGroup;

class FaqGroupRepository
{
    public function __construct(
        protected FaqGroup $model
    ) {
    }

    public function getAll(): Collection
    {
        return $this->model::query()->get();
    }


    public function platformPaginate(): LengthAwarePaginator
    {
        return $this->model::query()->defaultSort('created_at', 'asc')->paginate();
    }
    public function saveFromPlatform(?FaqGroup $model, array $data): FaqGroup
    {
        if ($model) {
            $model->fill($data)->save();
        } else {
            $model = $this->model::create($data);
        }

        return $model;
    }
    public function delete(string|FaqGroup $item): mixed
    {
        if ($item instanceof FaqGroup) {
            return $item->delete();
        }

        return $this->model::query()->whereId($item)->delete();
    }
}
