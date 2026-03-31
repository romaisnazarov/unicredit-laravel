<?php

declare(strict_types=1);

namespace Tech\Exchange\Rates\Services\Csv;

use Carbon\Carbon;
use Log;
use Tech\Exchange\Rates\Services\CurrencyRateService;
use Exception;

class CsvFileParser
{
    public function __construct(
        protected CurrencyRateService $currencyRateService,
        protected CsvStorageService $csvStorageService,
        protected CurrencyRateFactory $currencyRateFactory
    ) {
    }

    /**
     * @throws Exception
     */
    public function parseAndSaveByFileId(int $fileId, Carbon $dateFrom, Carbon $dateTo): bool
    {
        $filePath = $this->csvStorageService->getFilePathById($fileId);
        $result = $this->parseAndSave($filePath, $dateFrom, $dateTo);
        $this->csvStorageService->deleteFileById($fileId);

        return $result;
    }

    /**
     * @throws Exception
     */
    public function parseAndSave(string $filePath, Carbon $dateFrom, Carbon $dateTo): bool
    {
        $data = $this->csvStorageService->parseCsvFile($filePath);
        $items = $this->currencyRateFactory->createFromCsvData($data, $dateFrom, $dateTo);

        if (empty($items)) {
            return false;
        }

        $this->currencyRateService->createOrUpdate($items);
        $this->currencyRateService->resetCache();
        Log::info('Currency rate imported from csv file', ['filePath' => $filePath]);

        return true;
    }
}
