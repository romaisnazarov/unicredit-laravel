<?php

declare(strict_types=1);

namespace Tech\Exchange\Rates\Http\Downloader;

use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Csv;
use Symfony\Component\HttpFoundation\StreamedResponse;
use DateTime;

class CsvDownloadHandler extends AbstractDownloadHandler
{
    public function stream(): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        [$sheet, $headers] = $this->prepareSheet($spreadsheet);

        $this->formatDatesForCsv($sheet, $headers);

        return new StreamedResponse(static function () use ($spreadsheet): void {
            $writer = new Csv($spreadsheet);
            $writer->setDelimiter(',');
            $writer->setEnclosure('"');
            $writer->setLineEnding("\r\n");
            $writer->setSheetIndex(0);
            $writer->setUseBOM(true);
            $writer->save('php://output');
        }, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$this->filename.'"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ]);
    }

    private function formatDatesForCsv(Worksheet $sheet, array $headers): void
    {
        $dateColumnName = 'Данные актуальны на';
        $dateColumnIndex = array_search($dateColumnName, $headers, true);

        if ($dateColumnIndex === false) {
            return;
        }

        $columnLetter = Coordinate::stringFromColumnIndex($dateColumnIndex + 1);
        $lastRow = $sheet->getHighestRow();

        for ($row = 2; $row <= $lastRow; $row++) {
            $cell = $sheet->getCell($columnLetter.$row);
            $value = $cell->getValue();

            if ($value !== null && $value !== '') {
                $dateString = is_string($value) ? $value : (string) $value;
                $date = DateTime::createFromFormat('Y-m-d H:i:s', $dateString);
                if ($date !== false) {
                    $cell->setValue($date->format('d.m.Y H:i:s'));
                }
            }
        }
    }
}
