<?php

declare(strict_types=1);

namespace Tech\Exchange\Rates\Services\Xlsx;

use Log;
use Tech\Exchange\Rates\Services\CurrencyRateService;
use Tech\Exchange\Rates\Services\Csv\CurrencyRateFactory;
use Exception;

class XlsxFileParser
{
    public function __construct(
        protected CurrencyRateService $currencyRateService,
        protected XlsxStorageService $xlsxStorageService,
        protected CurrencyRateFactory $currencyRateFactory
    ) {
    }

    /**
     * @throws Exception
     */
    public function parseAndSaveByFileId(int $fileId): bool
    {
        $filePath = $this->xlsxStorageService->getFilePathById($fileId);
        $result = $this->parseAndSave($filePath);
        $this->xlsxStorageService->deleteFileById($fileId);

        return $result;
    }

    /**
     * @throws Exception
     */
    public function parseAndSave(string $filePath): bool
    {
        $data = $this->xlsxStorageService->parseXlsxFile($filePath);

        $dateFrom = $data['dateFrom'];
        $dateTo = $dateFrom->copy()->addDay();

        $items = $this->currencyRateFactory->createFromXlsxData($data['currenciesByType'], $dateFrom, $dateTo);

        if (empty($items)) {
            return false;
        }

        $this->currencyRateService->createOrUpdate($items);
        $this->currencyRateService->resetCache();
        Log::info('Currency rate imported from xlsx file', ['filePath' => $filePath]);

        return true;
    }
}
