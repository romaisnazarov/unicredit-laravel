<?php

declare(strict_types=1);

namespace Tech\Various\Content\Repositories\Information;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Tech\Various\Content\Models\Information\InformationItemProgram;

class InformationItemProgramRepository
{
    public function __construct(
        public InformationItemProgram $model
    ) {
    }

    public function getByInformationItemId(string $informationItemId): Collection
    {
        return $this->model::query()->with([
            'program' => static fn ($query) => $query->with(['tod'])
        ])->where('information_item_id', $informationItemId)->get();
    }

    public function delete(string|Model $item): mixed
    {
        if ($item instanceof Model) {
            return $item->delete();
        }

        return $this->model::whereId($item)->delete();
    }
}
