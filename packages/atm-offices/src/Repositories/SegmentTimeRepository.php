<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Repositories;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Tech\Atm\Office\Model\SegmentTime;

class SegmentTimeRepository
{
    public function __construct(
        protected SegmentTime $model
    ) {
    }

    public function save(Model $model): bool
    {
        return $model->save();
    }

    public function platformPagination(): LengthAwarePaginator
    {
        return $this->model::query()
            ->defaultSort('day', 'desc')
            ->paginate();
    }

    public function all(array $fields = ['*']): Collection
    {
        return $this->model->query()->select($fields)->get();
    }

    public function getByLocationIds(array $locationIds): Collection
    {
        return $this->model->query()
            ->select(
                $this->model->qualifyColumn('day'),
                $this->model->qualifyColumn('start'),
                $this->model->qualifyColumn('end'),
                'location_segment_time.location_id'
            )
            ->join(
                'location_segment_time',
                'location_segment_time.segment_time_id',
                '=',
                $this->model->qualifyColumn('id')
            )->whereIn('location_segment_time.location_id', $locationIds)->get();
    }

    public function findBySegment(int $day, string $start, string $end)
    {
        return $this->model::query()->where('day', $day)->where('start', $start)->where('end', $end)->first();
    }
}
