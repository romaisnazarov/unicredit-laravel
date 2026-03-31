<?php

declare(strict_types=1);

namespace Tech\Various\Content\Repositories\Information;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Tech\Various\Content\Models\Information\InformationItemUniversalCardCategory;

class InformationItemUniversalCardCategoryRepository
{
    public function __construct(
        public InformationItemUniversalCardCategory $model
    ) {
    }

    public function getByInformationItemId(string $informationItemId): Collection
    {
        return $this->model::query()
            ->with(['universalCardCategory'])
            ->where('information_item_id', $informationItemId)
            ->get();
    }

    public function delete(string|Model $item): mixed
    {
        if ($item instanceof Model) {
            return $item->delete();
        }

        return $this->model::whereId($item)->delete();
    }
}
