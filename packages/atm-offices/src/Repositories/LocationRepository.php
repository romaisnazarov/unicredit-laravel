<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Repositories;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Tech\Atm\Office\Model\Location;
use Tech\MainKernel\Filters\AbstractFilter;

class LocationRepository
{
    public function __construct(
        protected Location $model
    ) {
    }

    public function getQueryExistsByFilter(AbstractFilter $filter): Builder
    {
        $modelAttributeValueLocation = $this->getModelAttributeValueLocation();
        $attributeValuesTable = 'attribute_values';

        return $this->model->query()
            ->select(DB::raw(1))
            ->entityFilter($filter)
            ->leftJoin(
                $modelAttributeValueLocation->getTable(),
                $modelAttributeValueLocation->qualifyColumn('location_id'),
                '=',
                $this->model->qualifyColumn('id')
            )->whereColumn(
                $modelAttributeValueLocation->qualifyColumn('attribute_value_id'),
                $attributeValuesTable.'.id'
            );
    }

    protected function getModelAttributeValueLocation(): Model
    {
        return new class () extends Model {
            protected $table = 'attribute_value_location';
        };
    }

    public function getByFilter(AbstractFilter $filter)
    {
        return $this->model->query()
            ->select(['id', 'name', 'address', 'lat', 'lon', 'type', 'timezone'])
            ->entityFilter($filter)
            ->get();
    }

    public function detail(string $id): ?Location
    {
        return $this->model->query()
            ->select(['id', 'name', 'address', 'description', 'lat', 'lon', 'type', 'timezone'])
            ->where('id', $id)
            ->first();
    }
}
