<?php

declare(strict_types=1);

namespace Tech\Various\Content\Repositories\Information;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Tech\Various\Content\Models\Information\InformationTabSort;

final class InformationTabSortRepository
{
    public function __construct(private InformationTabSort $model)
    {
    }

    public function getByInformationId(string $id): Collection
    {
        return $this->model::query()->with([
            'tab' => static function ($query): void {
                $query->with(['tod'])->select('id', 'template');
            },
        ])->where('information_id', $id)->orderBy('sort')->get();
    }

    public function getActiveByInformationId(array $id): Collection
    {
        return $this->model::query()->with([
            'tab' => static function ($query): void {
                $query->with(['tod'])->select('id', 'template');
            }
        ])
            ->where('active', true)
            ->whereIn('information_id', $id)
            ->orderBy('sort')
            ->get();
    }

    public function saveFromPlatform(InformationTabSort $model, array $data): InformationTabSort
    {
        $model->fill($data)->save();
        return $model;
    }

    public function getModel(): InformationTabSort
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
}
