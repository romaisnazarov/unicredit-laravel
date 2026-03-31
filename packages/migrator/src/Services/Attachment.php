<?php

declare(strict_types=1);

namespace Tech\Migrator\Services;

final class Attachment
{
    public function __construct(
        private string $filePath,
        private string $key,
        private string $fileName,
        private ?string $group = ''
    ) {
    }

    public function getKey(): string
    {
        return $this->key;
    }

    public function getFilePath(): string
    {
        return $this->filePath;
    }

    public function getGroup(): string
    {
        return $this->group ?? '';
    }

    public function getFileName(): string
    {
        return $this->fileName;
    }
}
