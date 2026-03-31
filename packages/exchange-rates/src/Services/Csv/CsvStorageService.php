<?php

declare(strict_types=1);

namespace Tech\Exchange\Rates\Services\Csv;

use Orchid\Attachment\Models\Attachment;
use Storage;
use Dashboard;
use Exception;

class CsvStorageService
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
    public function parseCsvFile(string $filePath): array
    {
        if (!Storage::disk('public')->exists($filePath)) {
            throw new Exception("Файл не найден: ".$filePath);
        }

        $file = Storage::disk('public')->get($filePath);
        $lines = explode("\n", $file);

        return array_map(static fn ($line) => str_getcsv($line, ';'), $lines);
    }
}
