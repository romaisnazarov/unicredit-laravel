<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Repositories;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Tech\Atm\Office\Model\LocationSchedule;
use Tech\Page\Builder\Traits\DeleteRepo;

class LocationScheduleRepository
{
    use DeleteRepo;

    public function __construct(
        private readonly LocationSchedule $model
    ) {
    }

    public function saveFromPlatform(LocationSchedule $model): bool
    {
        return $model->save();
    }

    public function platformPagination(): LengthAwarePaginator
    {
        return $this->model::query()
            ->defaultSort('created_at', 'desc')
            ->paginate();
    }

    public function getByHash(array $hash): Collection
    {
        return $this->model::query()->select(['id', 'hash'])->whereIn('hash', $hash)->get();
    }

    public function multiInsert(array $data): bool
    {
        return $this->model::query()->insert($data);
    }

    public function findByLocationId(string $locationId): ?LocationSchedule
    {
        return $this->model::query()
            ->with([
                'schedule_items' => static function ($query): void {
                    $query->with(
                        [
                            'location_schedule_label' => static function ($query): void {
                                $query->with('tod');
                            },
                            'segment_time' => static function ($query): void {
                                $query->orderBy('day');
                            }
                        ]
                    );
                }
            ])
            ->select(['id'])
            ->whereRelation('locations', 'location_id', $locationId)
            ->first();
    }
}
