<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Documents;

use Illuminate\Support\Collection;
use Orchid\Attachment\Models\Attachment;
use Tech\MainKernel\Traits\Cachable;
use Tech\Various\Content\Models\Documents\Document;
use Tech\Various\Content\Repositories\Documents\DocumentRepository;
use Tech\Various\Content\Repositories\Documents\PageSectionBuilderDocumentRepository;
use Tech\Various\Content\Repositories\Information\InformationItemDocumentRepository;

final readonly class DocumentService
{
    use Cachable;

    private const string CACHE_KEY = 'document';

    public function __construct(
        private DocumentRepository                   $documentRepository,
        private PageSectionBuilderDocumentRepository $sectionBuilderDocumentRepository,
        private InformationItemDocumentRepository    $informationItemDocumentRepository,
    ) {
    }

    public function getBySectionBuilderId(string $sectionId): ?Collection
    {
        $sectionDocuments = $this->sectionBuilderDocumentRepository->getDocumentsIdBySectionId($sectionId);
        if ($sectionDocuments->isEmpty()) {
            return null;
        }

        $documentsId = $sectionDocuments->pluck('document_id')->toArray();
        $documents = $this->documentRepository->getByIds($documentsId)->keyBy('id');

        $documents = $this->prepareSizeFormat($documents);

        if ($documents->isEmpty()) {
            return null;
        }

        return $sectionDocuments->map(static fn ($sectionDocument) => $documents->get($sectionDocument->getAttribute('document_id')));
    }

    public function getByInformationItemId(string $informationItemId): ?Collection
    {
        $sectionDocuments = $this->informationItemDocumentRepository->getByInformationItemId($informationItemId);
        if ($sectionDocuments->isEmpty()) {
            return null;
        }

        $documentsId = $sectionDocuments->pluck('document_id')->toArray();
        $documents = $this->documentRepository->getByIds($documentsId)->keyBy('id');

        $documents = $this->prepareSizeFormat($documents);

        if ($documents->isEmpty()) {
            return null;
        }

        return $sectionDocuments->map(static fn ($sectionDocument) => $documents->get($sectionDocument->getAttribute('document_id')));
    }

    private function prepareSizeFormat(\Illuminate\Database\Eloquent\Collection $documents): \Illuminate\Database\Eloquent\Collection
    {
        return $documents->map(fn (Document $document) => $this->prepareSingleDocument($document))->filter();
    }

    public static function formatFileSize($bytes): string
    {
        $i = floor(log($bytes) / log(1024));

        $sizes = ['Б', 'КБ', 'МБ', 'ГБ'];

        $valueBySize = $bytes / (1024 ** $i);

        if ($i <= 1) {
            return sprintf('%d %s', ceil($valueBySize), $sizes[$i]);
        }

        return sprintf('%.02F %s', $valueBySize, $sizes[$i]);
    }

    private function prepareSingleDocument(Document $document): ?Document
    {
        /** @var Attachment $attachment */
        $attachment = $document->tod?->attachments->first();

        if ($attachment === null) {
            return null;
        }

        $attachment->setAttribute('human_size', self::formatFileSize($attachment->size));

        return $document;
    }

    public function getById(string $id): ?Document
    {
        $document = $this->documentRepository->getById($id);

        return $document ? $this->prepareSingleDocument($document) : null;
    }
}
