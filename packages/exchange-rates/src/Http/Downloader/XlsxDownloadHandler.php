<?php

declare(strict_types=1);

namespace Tech\Exchange\Rates\Http\Downloader;

use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;
use DateTime;

class XlsxDownloadHandler extends AbstractDownloadHandler
{
    public function stream(): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        [$sheet, $headers] = $this->prepareSheet($spreadsheet);

        $sheetName = pathinfo($this->filename, PATHINFO_FILENAME);
        $sheet->setTitle($sheetName);

        if (!empty($headers)) {
            $this->formatDatesForXlsx($sheet, $headers);
        }

        return new StreamedResponse(static function () use ($spreadsheet): void {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="'.$this->filename.'"',
        ]);
    }

    private function formatDatesForXlsx(Worksheet $sheet, array $headers): void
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
