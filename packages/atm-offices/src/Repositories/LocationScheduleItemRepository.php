<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Repositories;

use Illuminate\Support\Collection;
use Tech\Atm\Office\Model\LocationScheduleItem;
use Tech\Page\Builder\Traits\DeleteRepo;

class LocationScheduleItemRepository
{
    use DeleteRepo;

    public function __construct(
        private readonly LocationScheduleItem $model
    ) {
    }

    public function create(array $data): LocationScheduleItem
    {
        return $this->model->create($data);
    }

    public function getByScheduleId(string $id): Collection
    {
        return $this->model::query()->with([
            'location_schedule_label' => static function ($query): void {
                $query->with('tod');
            },
            'segment_time'
        ])
            ->leftJoin('segment_times', 'segment_times.id', '=', 'location_schedule_items.segment_time_id')
            ->where('location_schedule_id', $id)
            ->orderBy('location_schedule_label_id')
            ->orderBy('segment_times.day')
            ->select([
                'location_schedule_items.*',
                'segment_times.day',
                'segment_times.start',
                'segment_times.end'
            ])
            ->get();
    }
}
