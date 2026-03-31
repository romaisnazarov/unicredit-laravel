<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Import\Handlers;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Database\Connection;
use Illuminate\Log\Logger;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tech\Atm\Office\Import\Platform\ImportPlatform;
use Tech\Atm\Office\Jobs\ProcessXmlPageJob;
use Tech\Atm\Office\Model\Import;
use Tech\Atm\Office\Model\Location;
use Tech\Atm\Office\Services\ArrayExtractor;
use Tech\Atm\Office\Services\ImportMappingPathRegistry;
use Tech\Atm\Office\Services\ImportService;
use Tech\Atm\Office\Services\TimeZoneResolver;
use Throwable;

abstract class AbstractXmlImportHandler implements ImportHandler
{
    protected ?Logger $logger = null;
    protected ArrayExtractor $extractor;
    protected ?ImportPlatform $importPlatform = null;
    protected ImportValidator $validator;
    protected ImportMappingPathRegistry $mappingPathRegistry;

    protected Connection $connection;
    protected TimeZoneResolver $timezoneResolver;

    public function __construct(
        protected Import        $import,
        protected ImportService $service
    ) {
        $this->validator = $this->getValidator();
        $this->extractor = app(ArrayExtractor::class);
        $this->mappingPathRegistry = new ImportMappingPathRegistry($this->import, $this->service);
        $this->connection = app(Connection::class);
        $this->timezoneResolver = new TimeZoneResolver();
    }

    abstract protected function getValidator(): ImportValidator;

    public function importPlatform(): ImportPlatform
    {
        return $this->importPlatform;
    }

    public function setImportPlatform(ImportPlatform $importPlatform): static
    {
        $this->importPlatform = $importPlatform;
        return $this;
    }

    /**
     * @throws GuzzleException
     */
    public function import(): void
    {
        $baseUrl = $this->import->request['link'] ?? null;
        if (!$baseUrl) {
            throw new RuntimeException('URL для импорта не указан');
        }

        $totalPages = $this->fetchTotalPages($baseUrl);

        $startTime = now();
        $batchSize = config('atm-offices.import.batch', 150);
        $delayBetweenBatches = config('atm-offices.import.delay', 180);

        for ($page = 0; $page < $totalPages; $page++) {
            //new ProcessXmlPageJob($this->import, static::class, $baseUrl, $page)->handle();
            $batchNumber = (int)floor(($page - 1) / $batchSize);
            $delay = $batchNumber * $delayBetweenBatches;

            ProcessXmlPageJob::dispatch($this->import, static::class, $baseUrl, $page)
                ->delay($startTime->copy()->addSeconds($delay));
        }

        $this->logger?->info("Отправлено {$totalPages} заданий на импорт данных офисов и банкоматов");
    }


    /**
     * @throws GuzzleException
     */
    protected function fetchTotalPages(string $url): int
    {
        $client = new Client([
            'verify' => false,
            'timeout' => 60,
            'connect_timeout' => 10,
        ]);
        $response = $client->get($url, [
            'headers' => [
                'Accept' => 'application/xml',
            ]
        ]);

        if ($response->getStatusCode() !== 200) {
            throw new HttpException($response->getStatusCode());
        }

        $body = $response->getBody()->getContents();
        $xml = simplexml_load_string($body);
        return (int)($xml->totalPages ?? 1);
    }

    /**
     * @throws ValidationException
     * @throws Throwable
     */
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

            $this->connection->transaction(function () use ($mappingSegmentTimes, $mappingFields, $locationData): void {
                $location = $this->upsertLocation($locationData);

                $this->syncAttributes($location, $locationData, $mappingFields, 'attribute_values');
                $this->syncAttributes($location, $locationData, $mappingSegmentTimes, 'segment_times');
            });
        }

        $this->mappingPathRegistry->commit();
    }

    protected function extractNewPaths(array $data, array $usedFieldPaths, array $usedSegmentPaths): array
    {
        $fields = $this->extractor->extractAttributePaths($data, $this->getExtractedFields());
        $segments = $this->extractor->extractAttributePaths($data, $this->getExtractedSegmentTimes());

        $newFields = array_diff($fields, $usedFieldPaths);
        $newSegments = array_diff($segments, $usedSegmentPaths);

        return [$newFields, $newSegments];
    }

    protected function syncAttributes(Location $location, array $data, array $mappings, string $relationKey): void
    {
        $ids = [];

        foreach ($mappings as $map) {
            if (!isset($map[$relationKey])) {
                continue;
            }

            $matches = $this->extractor->matchXmlPath($data, $map['path']);

            if (!empty($matches)) {
                $ids = [...$ids, ...(array)$map[$relationKey]];
            }
        }

        $location->{$relationKey}()->sync($ids);
    }

    protected function extractLocations(array $xmlArray): array
    {
        return $xmlArray['content']['content'] ?? $xmlArray['content'] ?? [];
    }

    abstract protected function getExtractedFields(): array;

    abstract protected function getExtractedSegmentTimes(): array;

    abstract protected function upsertLocation(array $data): ?Location;

    public function setLogger(Logger $logger): static
    {
        $this->logger = $logger;

        return $this;
    }

    public function getLogger(): ?Logger
    {
        return $this->logger;
    }

    /**
     * @throws GuzzleException
     */
    public static function runImport(Import $import): void
    {
        self::makeInstanceFactory($import)->import();
    }

    /**
     * @throws GuzzleException
     * @throws Throwable
     * @throws ValidationException
     */
    public static function runJob(Import $import, string $url, int $page = 0): void
    {
        $client = new Client([
            'verify' => false,
            'timeout' => 120,
            'connect_timeout' => 10,
        ]);
        $response = $client->get($url, [
            'query' => ['page' => $page],
            'headers' => [
                'Accept' => 'application/xml',
            ]
        ]);

        $body = $response->getBody()->getContents();
        $xmlArray = json_decode(json_encode(simplexml_load_string($body)), true);
        self::makeInstanceFactory($import)->processXmlArray($xmlArray);
    }

    public static function makeInstanceFactory(Import $import): self
    {
        $service = app(ImportService::class);
        $logger = app(Logger::class);
        return new static($import, $service)->setLogger($logger);
    }

    public function __serialize(): array
    {
        return [
            'logger' => null,
            'extractor' => $this->extractor,
            'importPlatform' => $this->importPlatform,
            'import' => $this->import,
            'service' => $this->service,
        ];
    }

    public function __unserialize(array $data): void
    {
        $this->logger = app(Logger::class);
        $this->extractor = $data['extractor'];
        $this->importPlatform = $data['importPlatform'];
        $this->import = $data['import'];
        $this->service = $data['service'];
    }
}
