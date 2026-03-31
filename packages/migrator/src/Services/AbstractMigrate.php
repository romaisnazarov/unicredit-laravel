<?php

declare(strict_types=1);

namespace Tech\Migrator\Services;

use Illuminate\Http\UploadedFile;
use Orchid\Attachment\File;

abstract class AbstractMigrate
{
    protected array $attachments = [];

    protected string $migrationAttachmentsPath = '';

    abstract public static function slug(): string;

    abstract public function createData(?array $params = null): array;

    abstract public function up(?array $data = null): bool;

    abstract public function down(?array $data = null): bool;

    public function version(): string
    {
        return '0.0.1';
    }

    public function setAttachment(Attachment $attachment): self
    {
        $this->attachments[] = $attachment;
        return $this;
    }

    public function getAttachments(): array
    {
        return $this->attachments;
    }

    public function setMigrationAttachmentsPath(string $migrationAttachmentsPath): self
    {
        $this->migrationAttachmentsPath = $migrationAttachmentsPath;
        return $this;
    }

    protected function saveAttachments(array $rawAttachments): array
    {
        foreach ($rawAttachments as &$attachment) {
            $pathToFile = implode('/', [
                $this->migrationAttachmentsPath,
                $attachment['path']
            ]);

            $file = new UploadedFile($pathToFile, $attachment['original_name']);
            $attachmentModel = (new File(file: $file, group: $attachment['group']))->load();
            $attachment['id'] = $attachmentModel->getKey();
        }

        return $rawAttachments;
    }
}
