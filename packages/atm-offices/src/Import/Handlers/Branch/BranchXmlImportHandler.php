<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Import\Handlers\Branch;

use Str;
use Tech\Atm\Office\Enums\LocationType;
use Tech\Atm\Office\Import\Handlers\AbstractXmlImportHandler;
use Tech\Atm\Office\Import\Handlers\ImportValidator;
use Tech\Atm\Office\Model\Location;
use Tech\Atm\Office\Services\LocationScheduleService;

class BranchXmlImportHandler extends AbstractXmlImportHandler
{
    protected const array STARTED_PATH = [
        'metro', 'attribute.attribute', 'currency'
    ];

    /** @var $rawSchedule array<string, string> */
    private array $rawSchedule = [];

    /** @var $scheduleLocations array<string, Location[]> */
    private array $scheduleLocations = [];

    public static function type(): int
    {
        return 2;
    }

    protected function getValidator(): ImportValidator
    {
        return app(BranchImportValidator::class);
    }

    protected function getExtractedFields(): array
    {
        return self::STARTED_PATH;
    }

    protected function getExtractedSegmentTimes(): array
    {
        return ['workHours.workHours'];
    }

    protected function upsertLocation(array $data): ?Location
    {
        $type = LocationType::BRANCH;

        $extId = md5(Str::slug(mb_strtolower(mb_trim($type->value.$data['city'].$data['address']))));

        $lat = (float)$data['lat'];
        $lon = (float)$data['lon'];


        $dto = BranchImportDto::make(
            $extId,
            $type,
            $data['name'],
            implode(', ', array_filter([$data['address'], $data['city']])),
            $lat,
            $lon,
            mb_trim($data['language']),
            $this->timezoneResolver->resolve($lat, $lon),
            mb_trim($data['misc'] ?: '')
        );

        return Location::updateOrCreate([
            'ext_id' => $extId
        ], $dto->toArray());
    }

    protected function processXmlArray(array $xmlArray): void
    {
        $locations = $this->extractLocations($xmlArray);
        $mappingFields = $this->import->mapping['fields'] ?? [];
        $mappingSegmentTimes = $this->import->mapping['segment_times'] ?? [];

        $usedFieldPaths = array_column($mappingFields, 'path');
        $usedSegmentPaths = array_column($mappingSegmentTimes, 'path');

        foreach ($locations as $locationData) {
            if (!$this->validator->validate($locationData)) {
                continue;
            }

            [$fieldPaths, $segmentPaths] = $this->extractNewPaths($locationData, $usedFieldPaths, $usedSegmentPaths);

            $this->mappingPathRegistry->add('fields', $fieldPaths);
            $this->mappingPathRegistry->add('segment_times', $segmentPaths);

            $location = $this->connection->transaction(function () use ($mappingSegmentTimes, $mappingFields, $locationData) {
                $location = $this->upsertLocation($locationData);

                $this->syncAttributes($location, $locationData, $mappingFields, 'attribute_values');
                $this->syncAttributes($location, $locationData, $mappingSegmentTimes, 'segment_times');

                return $location;
            });

            $this->addSchedule($location, $locationData);
        }

        $this->mappingPathRegistry->commit();
        $this->commitSchedule();
    }

    private function addSchedule(Location $location, array $data): void
    {
        $res = $this->extractor->extractAttributePaths($data, $this->getExtractedSegmentTimes());
        if (!isset($res[0])) {
            return;
        }

        $rawSchedule = $res[0];
        $hash = md5($rawSchedule);

        $this->rawSchedule[$hash] = $rawSchedule;
        $this->scheduleLocations[$hash][] = $location;
    }

    private function commitSchedule(): void
    {
        $map = LocationScheduleService::getOrCreateMap($this->rawSchedule);
        /**
         * @var Location $scheduleLocation
         * */
        foreach ($this->scheduleLocations as $hash => $scheduleLocations) {
            if (!isset($map[$hash])) {
                continue;
            }

            foreach ($scheduleLocations as $scheduleLocation) {
                $scheduleLocation->schedules()->sync([$map[$hash]]);
            }
        }
    }
}
