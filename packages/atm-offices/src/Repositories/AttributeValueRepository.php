<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Repositories;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Tech\Atm\Office\Model\AttributeValue;
use Tech\Page\Builder\Traits\DeleteRepo;
use Tech\Page\Builder\Traits\SaveTranslationPlatformRepo;

class AttributeValueRepository
{
    use DeleteRepo;
    use SaveTranslationPlatformRepo;

    public function __construct(
        protected AttributeValue $model
    ) {
    }

    public function getByAttribute(string $id): Collection
    {
        return $this->model::query()->with(['translations'])->where('attribute_id', $id)->orderBy('updated_at', 'desc')->get();
    }

    public function getForSelectField(): Collection
    {
        return $this->model->query()->with(['tod', 'attribute.tod'])->get();
    }

    public function getFiltersByLocationQuery(Builder $locationQuery): Collection
    {
        $filterCode = ['services', 'partners'];

        return $this->model::query()->select(
            $this->model->qualifyColumn('id'),
            $this->model->qualifyColumn('attribute_id'),
            $this->model->qualifyColumn('options')
        )
            ->with(['tod', 'attribute' => static function ($query): void {
                $query->select('id', 'code', 'type', 'sort')->with('tod');
            }])
            ->whereRelation('attribute', static function ($query) use ($filterCode): void {
                $query->whereIn('code', $filterCode);
            })
            ->whereExists($locationQuery)
            ->get();
    }

    public function getByLocationIdsWithCode(array $locationIds, array $codes): Collection
    {
        return $this->model->query()
            ->with('tod')
            ->selectRaw(
                $this->model->qualifyColumn('id').' as id, '
                .'attributes.code, '.
                'attribute_value_location.location_id, '.
                'attributes.type, '.
                $this->model->qualifyColumn('options')
            )
            ->join(
                'attribute_value_location',
                'attribute_value_location.attribute_value_id',
                '=',
                $this->model->qualifyColumn('id')
            )
            ->join(
                'attributes',
                'attributes.id',
                '=',
                $this->model->qualifyColumn('attribute_id')
            )
            ->whereIn('attribute_value_location.location_id', $locationIds)
            ->whereIn('attributes.code', $codes)
            ->get();
    }
}
