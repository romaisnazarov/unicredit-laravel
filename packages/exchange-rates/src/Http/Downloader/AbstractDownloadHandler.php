<?php

declare(strict_types=1);

namespace Tech\Exchange\Rates\Http\Downloader;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use DateTime;
use DateTimeInterface;

abstract class AbstractDownloadHandler implements DownloadHandlerInterface
{
    protected const array COLUMN_MAPPING = [
        'currency_debit' => 'Валюта 1',
        'currency_credit' => 'Валюта 2',
        'unit' => 'Единица',
        'buy_rate' => 'Покупка',
        'sell_rate' => 'Продажа',
        'rate_type' => 'Тип',
        'date_from' => 'Данные актуальны на',
    ];

    protected const array RATE_TYPE_MAPPING = [
        'forex' => 'Счета физических и юридических лиц',
        'cash' => 'Обменные пункты',
        'atm' => 'Операции по картам',
    ];

    public function __construct(protected string $filename, protected array $data = [])
    {
    }

    protected function processData(array $data): array
    {
        return array_map(function ($row) {
            $processedRow = [];

            foreach ($row as $key => $value) {
                if ($key === 'date_to') {
                    continue;
                }

                $newKey = static::COLUMN_MAPPING[$key] ?? $key;
                $processedValue = $value;

                if ($key === 'date_from' && $value !== null) {
                    $processedValue = $this->normalizeDate($value);
                }

                if ($key === 'rate_type' && isset(static::RATE_TYPE_MAPPING[$value])) {
                    $processedValue = static::RATE_TYPE_MAPPING[$value];
                }

                $processedRow[$newKey] = $processedValue;
            }

            return $processedRow;
        }, $data);
    }

    protected function normalizeDate(mixed $dateValue): string
    {
        if ($dateValue instanceof DateTimeInterface) {
            return $dateValue->format('Y-m-d H:i:s');
        }

        if (is_string($dateValue)) {
            $formats = ['Y-m-d H:i:s', 'Y-m-d H:i:s.u', 'Y-m-d'];

            foreach ($formats as $format) {
                $date = DateTime::createFromFormat($format, $dateValue);
                if ($date !== false) {
                    return $date->format('Y-m-d H:i:s');
                }
            }

            $timestamp = strtotime($dateValue);
            if ($timestamp !== false) {
                return date('Y-m-d H:i:s', $timestamp);
            }
        }

        return (string) $dateValue;
    }

    protected function prepareSheet(Spreadsheet $spreadsheet): array
    {
        $sheet = $spreadsheet->getActiveSheet();
        $headers = [];

        if (!empty($this->data)) {
            $processedData = $this->processData($this->data);
            if (!empty($processedData) && isset($processedData[0])) {
                $headers = array_keys($processedData[0]);
                $sheet->fromArray([$headers]);
                $sheet->fromArray($processedData, null, 'A2');
            }
        }

        return [$sheet, $headers];
    }
}
