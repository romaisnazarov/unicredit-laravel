<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Services;

use DateTimeImmutable;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Tech\Atm\Office\Enums\LocationType;
use Tech\Atm\Office\Filters\LocationFilter;
use Tech\Atm\Office\Model\AttributeValue;
use Tech\Atm\Office\Model\Location;
use Tech\Atm\Office\Repositories\AttributeValueRepository;
use Tech\Atm\Office\Repositories\LocationRepository;
use Tech\Atm\Office\Services\Attributes\Types\AttributeTypeRegistry;
use DateMalformedStringException;
use DateInvalidTimeZoneException;
use DateTimeZone;

class LocationService
{
    protected const string CACHE_KEY = 'location';

    public function __construct(
        protected LocationRepository       $locationRepository,
        protected SegmentTimeService       $segmentTimeService,
        protected AttributeValueRepository $attributeValueRepository,
        protected LocationScheduleService  $locationScheduleService,
    ) {
    }

    /**
     * @throws DateMalformedStringException
     * @throws DateInvalidTimeZoneException
     */
    public function detail(string $id): ?Location
    {
        $locale = app()->getLocale();

        $location = $this->locationRepository->detail($id);
        if (!$location) {
            return null;
        }

        $attributes = $this->attributeValueRepository
            ->getByLocationIdsWithCode([$location->getKey()], ['underground', 'partners', 'currency', 'services'])
            ->groupBy('location_id');

        $this->prepareAttributeValues($location, $attributes);

        $segments = $this->segmentTimeService
            ->getByLocationIds([$location->getKey()])
            ->groupBy('location_id');

        if ($segments->isNotEmpty()) {
            $this->prepareSegmentTimes($location, $segments, $locale);
        }

        $this->prepareSchedule($location, $locale);

        return $location;
    }

    private function prepareSchedule(Location $location, string $locale): void
    {
        $schedule = $this->locationScheduleService->getItemsByLocationId($location->getKey());


        $location->setAttribute('schedule', $schedule->map(fn ($item) => [
            'label' =>  LocationType::isBranch($location->getAttribute('type')) ? $item['label']->tod->name : '',
            'parts' => $this->segmentTimeService->formatWorkHoursParts($item['segments']->toArray(), $locale),
        ]));
    }

    public function getByFilter(array $data, string $locale)
    {
        $filterData = array_merge(
            $data,
            $this->getFiltersByType($data['t'] ?? []),
            [LocationFilter::LOCALE => $locale]
        );
        unset($filterData['t']);

        $elements = $this->locationRepository->getByFilter(new LocationFilter($filterData));

        if ($elements->isEmpty()) {
            return null;
        }

        $this->joinAttributes($elements, ['underground', 'tags', 'partners']);
        $this->joinSegmentTimes($elements, $locale);

        return $elements;
    }

    protected function joinSegmentTimes(Collection $locations, string $locale): void
    {
        $segments = $this->segmentTimeService
            ->getByLocationIds($locations->pluck('id')->all())
            ->groupBy('location_id');

        foreach ($locations as $location) {
            $this->prepareSegmentTimes($location, $segments, $locale);
        }
    }

    /**
     * @throws DateMalformedStringException
     * @throws DateInvalidTimeZoneException
     * @throws Exception
     */
    protected function prepareSegmentTimes(Location $location, Collection $segments, string $locale): void
    {
        if (!$segments->has($location->getKey())) {
            return;
        }

        $timezone = $location->getAttribute('timezone') ?? 'UTC';
        $now = new DateTimeImmutable('now', new DateTimeZone('UTC'));
        $localNow = $now->setTimezone(new DateTimeZone($timezone));

        $day = (int)$localNow->format('w');
        $day = $day === 0 ? 7 : $day;

        /** @var Collection $locationSegments */
        $locationSegments = $segments->get($location->getKey());

        $location->setAttribute(
            'working_text',
            $this->segmentTimeService->formatWorkHours(
                $locationSegments->toArray(),
                $locale
            )
        );

        $daySegments = $locationSegments
            ->where('day', $day)
            ->sortBy('start')
            ->values();

        if ($daySegments->isNotEmpty()) {
            $firstSegment = $daySegments->first();
            $lastSegment = $daySegments->last();

            $startsAtMidnight = in_array($firstSegment->start, ['00:00:00', '00:01:00'], true);
            $endsBeforeMidnight = in_array($lastSegment->end, ['23:59:00', '23:59:59'], true);

            if ($startsAtMidnight && $endsBeforeMidnight) {
                if ($daySegments->count() === 1) {
                    $location->setAttribute('working_time', collect([
                        't' => __('Круглосуточно'),
                        's' => 'open'
                    ]));
                    return;
                }
            }
        }

        $currentTime = $localNow->format('H:i:s');

        foreach ($daySegments as $segment) {
            if ($segment->start <= $currentTime && $segment->end > $currentTime) {
                $location->setAttribute('working_time', collect([
                    't' => __('Открыто до :time', ['time' => mb_substr($segment->end, 0, 5)]),
                    's' => 'open'
                ]));
                return;
            }

            if ($segment->start > $currentTime) {
                $location->setAttribute('working_time', collect([
                    't' => __('Откроется в :time', ['time' => mb_substr($segment->start, 0, 5)]),
                    's' => 'will_open'
                ]));
                return;
            }
        }

        for ($daysOffset = 1; $daysOffset <= 7; $daysOffset++) {
            $checkDay = (($day - 1 + $daysOffset) % 7) + 1;

            $futureDaySegments = $locationSegments
                ->where('day', $checkDay)
                ->sortBy('start')
                ->values();

            if ($futureDaySegments->isNotEmpty()) {
                $nextSegment = $futureDaySegments->first();

                $dayLabels = [
                    'ru' => [1 => 'понедельник', 2 => 'вторник', 3 => 'среда', 4 => 'четверг',
                        5 => 'пятница', 6 => 'суббота', 7 => 'воскресенье'],
                    'en' => [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday',
                        5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'],
                ];
                $labels = $dayLabels[$locale] ?? $dayLabels['ru'];
                $dayName = $labels[$nextSegment->day] ?? '';

                if ($daysOffset === 1) {
                    $text = __('Откроется завтра в :time', ['time' => mb_substr($nextSegment->start, 0, 5)]);
                } else {
                    $text = __('Откроется в :day в :time', [
                        'day' => mb_strtolower($dayName),
                        'time' => mb_substr($nextSegment->start, 0, 5)
                    ]);
                }

                $location->setAttribute('working_time', collect(['t' => $text, 's' => 'will_open']));
                return;
            }
        }

        $location->setAttribute('working_time', collect([
            't' => __('Сегодня не работает'),
            's' => 'closed'
        ]));
    }

    protected function joinAttributes(Collection $locations, array $codes): void
    {
        $attributes = $this->attributeValueRepository
            ->getByLocationIdsWithCode($locations->pluck('id')->all(), $codes)
            ->groupBy('location_id');

        foreach ($locations as $location) {
            $this->prepareAttributeValues($location, $attributes);
        }
    }

    protected function prepareAttributeValues(Location $location, Collection $groupedByLocation): void
    {
        if (!$groupedByLocation->has($location->getKey())) {
            return;
        }
        /**
         * @var $attrs Collection<string, Collection>
         * */
        $attrs = $groupedByLocation->get($location->getKey())->groupBy('code');

        $this->setFirstAttr($location, $attrs, 'underground', 'underground');
        $this->setFirstAttr($location, $attrs, 'partners', 'partner');
        $this->setAttrList($location, $attrs, 'tags', 'tags');
        $this->setAttrList($location, $attrs, 'services', 'services', 'Услуги');
        $this->setAttrList($location, $attrs, 'currency', 'currency', 'Валюты');
    }

    protected function setFirstAttr(Location $location, Collection $attrs, string $code, string $attrName): void
    {
        if ($attrs->has($code) && $attrs[$code]->isNotEmpty()) {
            /**
             * @var $attrValue AttributeValue
             * */
            $attrValue = $attrs->get($code)?->first();

            if ($preparedVal = $this->prepareAttributeValueByHandler((int)$attrValue->getAttribute('type'), $attrValue)) {
                $location->setAttribute($attrName, $preparedVal);
                return;
            }

            $val = $attrValue?->getAttribute('tod')?->getAttribute('name');
            $location->setAttribute($attrName, collect(['v' => $val]));
        }
    }

    protected function setAttrList(Location $location, Collection $attrs, string $code, string $attrName, string $label = ''): void
    {
        if ($attrs->has($code)) {
            $items = $attrs[$code]
                ->map(static fn ($a) => $a?->getAttribute('tod')?->getAttribute('name'))
                ->filter();

            $location->setAttribute($attrName, collect([
                't' => __($label),
                'v' => $items
            ]));
        }
    }

    protected function prepareAttributeValueByHandler(int $type, AttributeValue $attributeValue): ?Collection
    {
        return AttributeTypeRegistry::make($type)->prepareAttributeValue($attributeValue);
    }

    public function getQueryExistsByFilter(array $data): Builder
    {
        return $this->locationRepository->getQueryExistsByFilter(new LocationFilter($data));
    }

    public function getFiltersByType(array $types): array
    {
        $f = [];

        foreach ($types as $type) {
            $f = array_merge_recursive($f, match ($type) {
                'offices' => [LocationFilter::TYPE => [LocationType::BRANCH->value]],
                'atms' => [LocationFilter::TYPE => [LocationType::ATM->value]],
                'available' => [LocationFilter::AVAILABLE => true],
                default => []
            });
        }

        return $f;
    }
}
