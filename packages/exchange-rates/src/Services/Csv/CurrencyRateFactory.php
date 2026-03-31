<?php

declare(strict_types=1);

namespace Tech\Exchange\Rates\Services\Csv;

use Carbon\Carbon;
use Tech\Exchange\Rates\Dto\CurrencyRateDto;
use Tech\Exchange\Rates\Enums\ExchangeRateType;

class CurrencyRateFactory
{
    private const array CSV_RATE_TYPES_COORDINATES = [
        ExchangeRateType::FOREX->value => [17, 46, 7, 9],
        ExchangeRateType::CASH->value => [17, 30, 0, 3],
        ExchangeRateType::ATM->value => [6, 8, 7, 9]
    ];

    public function createFromCsvData(array $data, Carbon $dateFrom, Carbon $dateTo): array
    {
        /*
         * Значение массивов - координаты ячеек
         * */
        return collect(self::CSV_RATE_TYPES_COORDINATES)
            ->flatMap(fn ($params, $type) => collect($this->extractData($data, ...$params))
                ->map(fn ($row) => $this->createCurrencyRateDto($type, $row, $dateFrom, $dateTo)))
            ->toArray();
    }

    public function createFromXlsxData(array $data, Carbon $dateFrom, Carbon $dateTo): array
    {
        $result = [];

        foreach ($data as $type => $rows) {
            foreach ($rows as $row) {
                if (ExchangeRateType::isCash($type) && count($row) < 4) {
                    continue;
                }

                if ((ExchangeRateType::isAtm($type) || ExchangeRateType::isForex($type)) && count($row) < 3) {
                    continue;
                }

                $result[] = $this->createCurrencyRateDto($type, $row, $dateFrom, $dateTo, fromXlsx: true)->toArray();
            }
        }

        return $result;
    }

    private function createCurrencyRateDto(
        string $type,
        array $row,
        Carbon $dateFrom,
        Carbon $dateTo,
        bool $fromXlsx = false
    ): CurrencyRateDto {
        [$currencyDebit, $currencyCredit] = explode('/', $row[0]);
        $currencyDebit = mb_strtoupper(mb_trim($currencyDebit));
        $currencyCredit = mb_strtoupper(mb_trim($currencyCredit));

        if ($fromXlsx) {
            [$unit, $buyRate, $sellRate] = $this->parseXlsxRates($type, $row);
        } else {
            [$unit, $buyRate, $sellRate] = $this->parseCsvRates($type, $row);
        }

        $itemsForHash = [
            $currencyDebit,
            $currencyCredit,
            $type,
            $buyRate,
            $sellRate,
            $dateFrom->format('Y-m-d H:i:s'),
            $dateTo->format('Y-m-d H:i:s')
        ];

        $externalId = md5(serialize($itemsForHash));

        return new CurrencyRateDto(
            $externalId,
            $currencyDebit,
            $currencyCredit,
            $type,
            $unit,
            $buyRate,
            $sellRate,
            '',
            $dateFrom,
            $dateTo,
            true
        );
    }

    private function parseXlsxRates(string $type, array $row): array
    {
        if (ExchangeRateType::isCash($type)) {
            return [
                (int)$row[1],
                (float)$row[2],
                (float)$row[3]
            ];
        }

        return [
            1,
            (float)$row[1],
            (float)$row[2]
        ];
    }

    private function parseCsvRates(string $type, array $row): array
    {
        $buyIndex = ExchangeRateType::isCash($type) ? 2 : 1;
        $sellIndex = ExchangeRateType::isCash($type) ? 3 : 2;

        return [
            1,
            (float)str_replace(',', '.', $row[$buyIndex]),
            (float)str_replace(',', '.', $row[$sellIndex])
        ];
    }

    private function extractData(array $data, int $startRow, int $endRow, int $startCol, int $endCol): array
    {
        return array_filter(
            array_map(
                static fn ($row) => isset($data[$row]) ? array_slice($data[$row], $startCol, ($endCol - $startCol + 1)) : null,
                range($startRow, $endRow)
            )
        );
    }
}
