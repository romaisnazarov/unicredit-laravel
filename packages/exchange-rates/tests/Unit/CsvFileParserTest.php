<?php

declare(strict_types=1);

namespace Tech\Exchange\Rates\Tests\Unit;

use Carbon\Carbon;
use Mockery;
use Storage;
use Tech\Exchange\Rates\Services\Csv\CsvFileParser;
use Tech\Exchange\Rates\Services\Csv\CsvStorageService;
use Tech\Exchange\Rates\Services\Csv\CurrencyRateFactory;
use Tech\Exchange\Rates\Services\CurrencyRateService;
use Tests\TestCase;
use Exception;

class CsvFileParserTest extends TestCase
{
    private $currencyRateService;
    private $csvStorageService;
    private $currencyRateFactory;
    private $csvFileParser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->currencyRateService = Mockery::mock(CurrencyRateService::class);
        $this->csvStorageService = Mockery::mock(CsvStorageService::class);
        $this->currencyRateFactory = Mockery::mock(CurrencyRateFactory::class);

        $this->csvFileParser = new CsvFileParser(
            $this->currencyRateService,
            $this->csvStorageService,
            $this->currencyRateFactory
        );
    }

    /**
     * @throws Exception
     */
    public function test_parse_and_save_by_file_id(): void
    {
        $fileId = 1;
        $filePath = 'file.csv';
        $dateFrom = Carbon::now();
        $dateTo = Carbon::now();

        $this->csvStorageService->shouldReceive('getFilePathById')->with($fileId)->andReturn($filePath);
        $this->csvStorageService->shouldReceive('deleteFileById')->with($fileId);
        $this->csvStorageService->shouldReceive('parseCsvFile')->with($filePath)->andReturn([]);

        $this->currencyRateFactory->shouldReceive('createFromCsvData')->with([], $dateFrom, $dateTo)->andReturn([]);
        $this->currencyRateService->shouldReceive('createOrUpdate');
        $this->currencyRateService->shouldReceive('resetCache');

        $result = $this->csvFileParser->parseAndSaveByFileId($fileId, $dateFrom, $dateTo);
        $this->assertFalse($result);
    }

    public function test_parse_csv_file_throws_exception_when_file_not_exists(): void
    {
        Storage::shouldReceive('disk')->with('public')->andReturnSelf();
        Storage::shouldReceive('exists')->with('invalid.csv')->andReturn(false);

        $this->expectException(Exception::class);
        $this->csvStorageService->parseCsvFile('invalid.csv');
    }
}
