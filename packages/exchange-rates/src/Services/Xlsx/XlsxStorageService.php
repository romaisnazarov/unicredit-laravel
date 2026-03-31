<?php

declare(strict_types=1);

namespace Tech\Exchange\Rates\Services\Xlsx;

use Carbon\Carbon;
use Orchid\Attachment\Models\Attachment;
use Dashboard;
use Exception;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;

class XlsxStorageService
{
    public function getFilePathById(int $fileId): string
    {
        $fileDb = Dashboard::modelClass(Attachment::class)->findOrFail($fileId);

        return $fileDb->physicalPath();
    }

    public function deleteFileById(int $fileId): void
    {
        Dashboard::modelClass(Attachment::class)->where('id', $fileId)->delete();
    }

    /**
     * @throws Exception
     */
    public function parseXlsxFile(string $filePath): array
    {
        if (!Storage::disk('public')->exists($filePath)) {
            throw new Exception("Файл не найден: ".$filePath);
        }

        $fullPath = Storage::disk('public')->path($filePath);

        $spreadsheet = IOFactory::load($fullPath);
        $sheet = $spreadsheet->getActiveSheet();

        $atm = $this->readTable($sheet, ['H', 'I', 'J'], 5, 7);
        $cash = $this->readTable($sheet, ['A', 'B', 'C', 'D'], 15, 28);
        $forex = $this->readTable($sheet, ['H', 'I', 'J'], 15, 44);
        $dateFrom = $this->readTable($sheet, ['H'], 1, 1);

        $currenciesByType = [
            'atm' => $atm,
            'cash' => $cash,
            'forex' => $forex,
        ];

        return [
            'currenciesByType' => $this->arrayToNumerable($currenciesByType),
            'dateFrom' => $this->parseAndFormatDateFrom($dateFrom[0]['H'])
        ];
    }

    private function readTable(Worksheet $sheet, array $columns, int $rowStart, int $rowEnd): array
    {
        $rows = [];

        for ($row = $rowStart; $row <= $rowEnd; $row++) {
            $rowData = [];
            foreach ($columns as $col) {
                $cell = $sheet->getCell($col.$row);
                $rowData[$col] = $cell->getCalculatedValue();
            }
            $rows[] = $rowData;
        }

        return $rows;
    }

    private function arrayToNumerable(array $data): array
    {
        return array_map(
            static fn (array $subarray) => array_map(
                static fn (array $item) => array_values($item),
                array_values($subarray)
            ),
            $data
        );
    }

    private function parseAndFormatDateFrom(string $dateFrom): ?Carbon
    {
        $parts = explode(' ', $dateFrom);
        $timePart = end($parts);
        $datePart = prev($parts);

        $extractedDate = $datePart.' '.$timePart;
        return Carbon::createFromFormat('d/m/Y H:i:s', $extractedDate);
    }
}
