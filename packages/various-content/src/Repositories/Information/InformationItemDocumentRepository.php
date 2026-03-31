<?php

declare(strict_types=1);

namespace Tech\Various\Content\Repositories\Information;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Tech\Various\Content\Models\Information\InformationItemDocument;

class InformationItemDocumentRepository
{
    public function __construct(
        protected InformationItemDocument $model
    ) {
    }

    public function getByInformationItemId(string $informationItemId): Collection
    {
        return $this->model::query()->with([
            'document' => static fn ($query) => $query->with(['tod'])
        ])
            ->where('information_item_id', $informationItemId)
            ->orderBy('sort')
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
