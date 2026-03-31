<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Services;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Tech\Atm\Office\Model\LocationSchedule;
use Tech\Atm\Office\Repositories\LocationScheduleRepository;

readonly class LocationScheduleService
{
    public function __construct(
        private LocationScheduleRepository $repository
    ) {
    }

    /**
     * @return Collection<Collection[]>
     * */
    public function getItemsByLocationId(string $locationId): ?Collection
    {
        $res = $this->repository->findByLocationId($locationId);

        /**
         * @var Collection $items
         * */
        $items = $res->exists ? $res->getAttribute('schedule_items') : null;
        if ($items === null) {
            return null;
        }

        unset($res);

        return $items->groupBy('location_schedule_label_id')->map(static fn (Collection $items) => Collection::make([
            'label' => $items->first()->location_schedule_label,
            'segments' =>  $items->map->segment_time
        ]))->values();
    }

    public function platformPagination(): LengthAwarePaginator
    {
        return $this->repository->platformPagination();
    }

    public function deleteByModel(LocationSchedule $value): ?bool
    {
        return $this->repository->delete($value);
    }

    public function saveFromPlatform(LocationSchedule $schedule): bool
    {
        return $this->repository->saveFromPlatform($schedule);
    }

    /**
     * @return array<string, string>
     * */
    public function getMapAndCreate(array $rawItems): array
    {
        $rawItemsCollection = collect($rawItems);

        $hash = $rawItemsCollection->pluck('hash')->toArray();

        $dbItems = $this->repository->getByHash($hash);

        $dbItemsMap = $dbItems->pluck('id', 'hash');

        $forCreate = $rawItemsCollection->filter(static fn ($item) => !$dbItemsMap->has($item['hash']));

        $this->repository->multiInsert($forCreate->toArray());

        $dbItemsCreated = $forCreate->isNotEmpty() ? $this->repository->getByHash($forCreate->pluck('hash')->toArray()) : new Collection();

        return $dbItems->merge($dbItemsCreated)->pluck('id', 'hash')->toArray();
    }


    /**
     * @return array<string, string>
     *
     * @var array<string, string> $data
     */
    public static function getOrCreateMap(array $data): array
    {
        $preparedData = [];
        foreach ($data as $h => $rawItem) {
            $preparedData[] = [
                'id' => Str::uuid7()->toString(),
                'hash' => $h,
                'raw_schedule' => $rawItem,
                'created_at' => now(),
                'updated_at' => now()
            ];
        }

        return app(self::class)->getMapAndCreate($preparedData);
    }
}
