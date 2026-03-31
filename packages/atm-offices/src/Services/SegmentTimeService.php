<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Services;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Tech\Atm\Office\Model\SegmentTime;
use Tech\Atm\Office\Repositories\SegmentTimeRepository;
use DateTimeImmutable;

class SegmentTimeService
{
    public function __construct(
        protected SegmentTimeRepository $repository
    ) {
    }

    public function createSegmentTime(int $day, string $start, string $end): ?SegmentTime
    {
        $model = new SegmentTime([
            'day' => $day,
            'start' => $start,
            'end' => $end
        ]);

        if ($this->repository->save($model)) {
            return $model;
        }

        return null;
    }

    public function getOrCreate(int $day, string $start, string $end): SegmentTime
    {
        if ($s = $this->repository->findBySegment($day, $start, $end)) {
            return $s;
        }

        return $this->createSegmentTime($day, $start, $end);
    }

    public function platformPagination(): LengthAwarePaginator
    {
        return $this->repository->platformPagination();
    }

    public function getForSelectField(): Collection
    {
        return $this->repository
            ->all(['id', 'day', 'start', 'end'])
            ->mapWithKeys(static fn (SegmentTime $s) => [
                $s->getKey() => sprintf('w %s [%s - %s]', $s->getAttribute('day'), $s->getAttribute('start'), $s->getAttribute('end'))
            ]);
    }

    public function getByLocationIds(array $locationIds): Collection
    {
        return $this->repository->getByLocationIds($locationIds);
    }

    public function formatWorkHours(array $segments, string $locale = 'ru'): string
    {
        return implode(', ', $this->formatWorkHoursParts($segments, $locale));
    }

    public function formatWorkHoursParts(array $segments, string $locale = 'ru'): array
    {
        $dayLabels = [
            'ru' => [1 => 'Пн', 2 => 'Вт', 3 => 'Ср', 4 => 'Чт', 5 => 'Пт', 6 => 'Сб', 7 => 'Вс'],
            'en' => [1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri', 6 => 'Sat', 7 => 'Sun'],
        ];

        $labels = $dayLabels[$locale] ?? $dayLabels['ru'];

        $grouped = [];

        foreach ($segments as $segment) {
            $key = new DateTimeImmutable($segment['start'])->format('H:i').'-'.new DateTimeImmutable($segment['end'])->format('H:i');
            $grouped[$key][] = (int)$segment['day'];
        }

        $parts = [];

        foreach ($grouped as $timeRange => $daysList) {
            sort($daysList);
            $dayGroups = $this->groupConsecutiveDays($daysList);

            foreach ($dayGroups as $group) {
                if (count($group) === 1) {
                    $dayLabel = $labels[$group[0]];
                } else {
                    $dayLabel = $labels[$group[0]].'-'.$labels[$group[count($group) - 1]];
                }

                $parts[] = "{$dayLabel}: ".mb_substr($timeRange, 0, 5).'-'.mb_substr($timeRange, 6, 5);
            }
        }

        return $parts;
    }
    protected function groupConsecutiveDays(array $days): array
    {
        $result = [];
        $group = [];

        foreach ($days as $i => $day) {
            if ($i === 0 || $day === $days[$i - 1] + 1) {
                $group[] = $day;
            } else {
                $result[] = $group;
                $group = [$day];
            }
        }

        if (!empty($group)) {
            $result[] = $group;
        }

        return $result;
    }
}
