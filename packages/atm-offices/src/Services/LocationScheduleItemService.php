<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Services;

use Illuminate\Support\Collection;
use Tech\Atm\Office\Model\LocationScheduleItem;
use Tech\Atm\Office\Repositories\LocationScheduleItemRepository;

readonly class LocationScheduleItemService
{
    public function __construct(
        private LocationScheduleItemRepository $repository
    ) {
    }

    public function create(string $scheduleId, string $scheduleLabelId, string $segmentTimeId): LocationScheduleItem
    {
        return $this->repository->create([
            'location_schedule_id' => $scheduleId,
            'location_schedule_label_id' => $scheduleLabelId,
            'segment_time_id' => $segmentTimeId
        ]);
    }

    public function deleteByModel(LocationScheduleItem $value): ?bool
    {
        return $this->repository->delete($value);
    }

    public function getByScheduleId(string $id): Collection
    {
        return $this->repository->getByScheduleId($id);
    }
}
