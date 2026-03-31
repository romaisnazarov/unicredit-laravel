<?php

declare(strict_types=1);

namespace Tech\MainKernel\Services;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;
use SimpleXMLElement;
use Tech\Various\Content\Models\Documents\Document;
use Tech\Various\Content\Repositories\Documents\DocumentRepository;
use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Pool;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Exception\RequestException;

class LegacyFileMigrationService
{
    private array $excludedExtensions = ['jpg', 'jpeg', 'png', 'svg', 'gif', 'bmp', 'webp', 'mp4', 'exe', 'json'];
    private array $errors = [];
    private array $warnings = [];
    private array $updatedAttachments = [];
    private Collection $documents;
    private string $host;

    public function __construct(
        private readonly DocumentRepository $documentRepository,
    ) {
        $this->documents = $this->documentRepository->getAllWithAttachments();
    }

    public function migrate(array $files, string $host, array $options, ?callable $progressCallback = null): array
    {
        $this->createSymlink();
        $this->host = $host;
        return $this->processMigration($files, $options, $progressCallback);
    }

    private function createSymlink(): void
    {
        $target = storage_path('app/public/legacy/content');
        $link = public_path('content');

        if (!file_exists($target)) {
            mkdir($target, 0755, true);
        }

        if (!file_exists($link)) {
            symlink($target, $link);
        }
    }

    public function parseAtomFeed(SimpleXMLElement $xml): array
    {
        $files = [];
        $namespaces = $xml->getNamespaces(true);

        foreach ($xml->entry as $entry) {
            $title = html_entity_decode((string)$entry->title, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $mediaContent = $entry->children($namespaces['media'] ?? 'http://search.yahoo.com/mrss/')->content;
            $url = (string)($mediaContent['url'] ?? $entry->link['href'] ?? '');

            $originalPath = $this->extractRelativePath($url);
            $decodedPath = urldecode($originalPath);

            if (empty($originalPath) || empty($title)) {
                continue;
            }

            $files[] = [
                'original_path' => $originalPath,
                'decoded_path' => $decodedPath,
                'title' => $title,
                'name' => basename($decodedPath),
                'url' => $url,
                'type' => (string)($mediaContent['type'] ?? ''),
                'published' => isset($entry->published) ? (string)$entry->published : null,
            ];
        }

        return $files;
    }

    private function processMigration(array $files, array $options, ?callable $progressCallback = null): array
    {
        $results = [
            'files_downloaded' => 0,
            'files_skipped' => 0,
            'files_excluded' => 0,
            'files_failed' => 0,
            'documents_found' => 0,
            'documents_created' => 0,
            'attachments_updated' => 0,
            'attachments_created' => 0,
            'attachments_skipped' => 0,
            'legacy_urls_saved' => 0,
        ];

        $duplicateTitles = $this->findDuplicateTitles($files);
        $downloadResults = $this->downloadFiles($files, $options);

        foreach ($files as $index => $fileData) {
            $this->processFile($fileData, $downloadResults[$index] ?? null, $results, $duplicateTitles);

            if ($progressCallback) {
                $progressCallback();
            }
        }

        return [
            'results' => $results,
            'errors' => $this->errors,
            'warnings' => $this->warnings,
            'updated_attachments' => $this->updatedAttachments,
        ];
    }

    private function findDuplicateTitles(array $files): array
    {
        $titleGroups = [];

        foreach ($files as $fileData) {
            $title = $fileData['title'] ?? '';
            if (!empty($title)) {
                $titleGroups[$title][] = $fileData;
            }
        }

        return array_filter($titleGroups, static fn ($files) => count($files) > 1);
    }

    private function processFile(array $fileData, ?array $downloadResult, array &$results, array $duplicateTitles): void
    {
        $originalPath = $fileData['original_path'];
        $decodedPath = $fileData['decoded_path'];
        $extension = mb_strtolower(pathinfo($decodedPath, PATHINFO_EXTENSION));

        if (empty($originalPath)) {
            $this->addError('Invalid data', "Empty path or title: ".json_encode($fileData));
            return;
        }

        if (in_array($extension, $this->excludedExtensions)) {
            $results['files_excluded']++;
            return;
        }

        if (!$downloadResult) {
            $results['files_failed']++;
            $this->addError('Download failed', "No download result for: {$originalPath}");
            return;
        }

        if (isset($downloadResult['skipped']) && $downloadResult['skipped']) {
            $results['files_skipped']++;
            $this->processDocument($fileData, $downloadResult['local_path'], $results, $duplicateTitles);
            return;
        }

        if ($downloadResult['success']) {
            $results['files_downloaded']++;
            $this->processDocument($fileData, $downloadResult['local_path'], $results, $duplicateTitles);
        } else {
            $results['files_failed']++;
            $this->addError('Download failed', "{$originalPath}: {$downloadResult['error']}");
        }
    }

    private function processDocument(array $fileData, string $localPath, array &$results, array $duplicateTitles): void
    {
        $title = $fileData['title'];
        $fileName = basename($fileData['decoded_path']);
        $legacyUrl = $this->getLegacyUrl($fileData['url'], $this->host);
        $filePathAfterDam = $this->extractPathAfterDam($fileData['original_path']);

        if (empty(mb_trim($title))) {
            $title = pathinfo($fileName, PATHINFO_FILENAME);
        }

        try {
            // Проверяем существование документа с модифицированным заголовком (для повторных запусков)
            $potentialModifiedTitle = $this->createModifiedTitle($title, $filePathAfterDam);
            $existingModifiedDocument = $this->findDocumentsByTitle($potentialModifiedTitle)->first();

            if ($existingModifiedDocument) {
                $this->addLegacyUrlToDocument($existingModifiedDocument, $legacyUrl);
                $this->updateDocumentAttachment($existingModifiedDocument, $fileData, $localPath, $results);
                $results['legacy_urls_saved']++;
                $results['documents_found']++;
                return;
            }

            $isDuplicateTitle = isset($duplicateTitles[$title]);

            if ($isDuplicateTitle) {
                $this->processDuplicateTitle($fileData, $localPath, $results, $title, $fileName, $legacyUrl, $filePathAfterDam);
            } else {
                $this->processUniqueTitle($fileData, $localPath, $results, $title, $fileName, $legacyUrl, $filePathAfterDam);
            }
        } catch (Exception $e) {
            $this->addError('Document processing', "{$title}: {$e->getMessage()}");
        }
    }

    private function findDocumentsByTitle(string $title): ?Collection
    {
        return $this->documents->filter(static function (Document $document) use ($title) {
            $translation = $document->translation_or_default;

            if (!$translation) {
                return false;
            }

            if (!empty($translation->admin_title)) {
                return $translation->admin_title === $title;
            }

            return $translation->title === $title;
        });
    }

    private function processUniqueTitle(array $fileData, string $localPath, array &$results, string $title, string $fileName, string $legacyUrl, string $filePathAfterDam): void
    {
        $matchingDocuments = $this->findDocumentsByTitle($title);

        if ($matchingDocuments->isEmpty()) {
            $document = $this->documentRepository->createDocumentWithTitle($title);
            $results['documents_created']++;
            $this->addLegacyUrlToDocument($document, $legacyUrl);
            $this->updateDocumentAttachment($document, $fileData, $localPath, $results);
            $results['legacy_urls_saved']++;
        } else {
            $results['documents_found'] += $matchingDocuments->count();
            foreach ($matchingDocuments as $document) {
                $this->addLegacyUrlToDocument($document, $legacyUrl);
                $this->updateDocumentAttachment($document, $fileData, $localPath, $results);
                $results['legacy_urls_saved']++;
            }
        }
    }

    private function processDuplicateTitle(array $fileData, string $localPath, array &$results, string $title, string $fileName, string $legacyUrl, string $filePathAfterDam): void
    {
        $matchingDocuments = $this->findDocumentsByTitle($title);

        if ($matchingDocuments->isEmpty()) {
            $modifiedTitle = $this->createModifiedTitle($title, $filePathAfterDam);
            $existingDocument = $this->findDocumentsByTitle($modifiedTitle)->first();

            if ($existingDocument) {
                $this->addLegacyUrlToDocument($existingDocument, $legacyUrl);
                $this->updateDocumentAttachment($existingDocument, $fileData, $localPath, $results);
                $results['legacy_urls_saved']++;
                $results['documents_found']++;
            } else {
                $document = $this->documentRepository->createDocumentWithTitle($title, $modifiedTitle);
                $results['documents_created']++;
                $this->addLegacyUrlToDocument($document, $legacyUrl);
                $this->updateDocumentAttachment($document, $fileData, $localPath, $results);
                $results['legacy_urls_saved']++;
                $this->addWarning("Created document with modified title: '{$modifiedTitle}'");
            }
        } else {
            $matchingAttachmentDocument = $this->findDocumentWithMatchingAttachment($matchingDocuments, $fileName, $legacyUrl);

            if ($matchingAttachmentDocument) {
                $this->addLegacyUrlToDocument($matchingAttachmentDocument, $legacyUrl);
                $this->updateDocumentAttachment($matchingAttachmentDocument, $fileData, $localPath, $results);
                $results['legacy_urls_saved']++;
            } else {
                $modifiedTitle = $this->createModifiedTitle($title, $filePathAfterDam);
                $existingDocument = $this->findDocumentsByTitle($modifiedTitle)->first();

                if ($existingDocument) {
                    $this->addLegacyUrlToDocument($existingDocument, $legacyUrl);
                    $this->updateDocumentAttachment($existingDocument, $fileData, $localPath, $results);
                    $results['legacy_urls_saved']++;
                    $results['documents_found']++;
                } else {
                    $document = $this->documentRepository->createDocumentWithTitle($title, $modifiedTitle);
                    $results['documents_created']++;
                    $this->addLegacyUrlToDocument($document, $legacyUrl);
                    $this->updateDocumentAttachment($document, $fileData, $localPath, $results);
                    $results['legacy_urls_saved']++;
                    $this->addWarning("Created document with modified title: '{$modifiedTitle}' for file: {$fileName}");
                }
            }
        }
    }

    private function findDocumentWithMatchingAttachment(Collection $documents, string $fileName, string $legacyUrl): ?Document
    {
        foreach ($documents as $document) {
            $attachment = $this->documentRepository->getAttachments($document)?->first();
            if ($attachment) {
                if (
                    urldecode($attachment->original_name) === $fileName
                    || ($document->legacy_url && $document->legacy_url === $legacyUrl)
                ) {
                    return $document;
                }
            }
        }

        return null;
    }

    private function createModifiedTitle(string $originalTitle, string $filePathAfterDam): string
    {
        $significantPart = $this->extractSignificantPathPart($filePathAfterDam);
        return $originalTitle.' ('.$significantPart.')';
    }

    private function extractSignificantPathPart(string $filePathAfterDam): string
    {
        $ceePosition = mb_strpos($filePathAfterDam, 'cee2020-pws-ru/');

        if ($ceePosition !== false) {
            $significantPart = mb_substr($filePathAfterDam, $ceePosition + 15);
        } else {
            $significantPart = mb_ltrim($filePathAfterDam, '/');
        }

        return rawurldecode($significantPart);
    }

    private function extractPathAfterDam(string $originalPath): string
    {
        $damPosition = mb_strpos($originalPath, '/dam/');

        if ($damPosition !== false) {
            return mb_substr($originalPath, $damPosition + 5);
        }

        return mb_ltrim($originalPath, '/');
    }

    private function addLegacyUrlToDocument(Document $document, string $legacyUrl): void
    {
        try {
            $decodedUrl = $this->decodeCyrillicOnly($legacyUrl);
            $document->legacy_url = $decodedUrl;
            $document->save();
        } catch (Exception $e) {
            $this->addError('Legacy URL saving', "Document {$document->id}: {$e->getMessage()}");
        }
    }

    // Декодирует только кириллические символы в URL, оставляя пробелы закодированными
    private function decodeCyrillicOnly(string $url): string
    {
        $pattern = '/(%D[0-9A-F]%[0-9A-F]{2})/i';
        return preg_replace_callback($pattern, static fn ($matches) => urldecode($matches[1]), $url);
    }

    private function addWarning(string $message): void
    {
        if (!isset($this->warnings['created_duplicate_documents'])) {
            $this->warnings['created_duplicate_documents'] = [];
        }
        $this->warnings['created_duplicate_documents'][] = $message;
    }

    private function updateDocumentAttachment(Document $document, array $fileData, string $localPath, array &$results): void
    {
        $title = $fileData['title'];
        $fileName = $fileData['name'];

        if (!Storage::disk('public')->exists($localPath)) {
            $this->addError('File not found', $localPath);
            return;
        }

        $currentAttachment = $this->documentRepository->getAttachments($document)?->first();
        $newFileSize = Storage::disk('public')->size($localPath);
        $newFileName = $fileName;
        $currentFileName = urldecode($currentAttachment->original_name ?? '');
        $needsUpdate = !$currentAttachment ||
            $currentFileName !== $newFileName ||
            ($currentAttachment->size ?? 0) !== $newFileSize;

        if (!$needsUpdate) {
            $results['attachments_skipped']++;
            return;
        }

        try {
            $filePath = Storage::disk('public')->path($localPath);
            $this->documentRepository->updateDocumentAttachments($document, $filePath, $fileName);

            if (!$currentAttachment) {
                $results['attachments_created']++;
            } else {
                $results['attachments_updated']++;
                $this->updatedAttachments[] = [
                    'document_title' => $document->admin_title ?? $title,
                    'old_filename' => $currentFileName,
                    'new_filename' => $newFileName,
                ];
            }
        } catch (Exception $e) {
            $this->addError('Attachment update', "{$title}: {$e->getMessage()}");
        }
    }

    private function downloadFiles(array $files, array $options): array
    {
        $client = new Client([
            'timeout' => 30,
            'connect_timeout' => 10,
            'verify' => false,
            'headers' => [
                'User-Agent' => 'Mozilla/5.0 (compatible; Laravel Http)',
                'Accept' => '*/*',
                'Accept-Encoding' => 'gzip, deflate, br, zstd',
            ],
        ]);

        $results = [];
        $skipExisting = $options['skip-existing-files'] ?? false;
        $existingFiles = [];

        if ($skipExisting) {
            $paths = array_map(static fn ($file) => "legacy/{$file['decoded_path']}", $files);
            foreach ($paths as $path) {
                $existingFiles[$path] = Storage::disk('public')->exists($path);
            }
        }

        $host = $this->host;
        $requests = static function ($files) use ($skipExisting, $existingFiles, $host) {
            foreach ($files as $index => $fileData) {
                $localPath = "legacy/{$fileData['decoded_path']}";

                if ($skipExisting && ($existingFiles[$localPath] ?? false)) {
                    continue;
                }

                $url = mb_rtrim($host, '/').$fileData['original_path'];

                yield $index => new Request('GET', $url, [
                    'User-Agent' => 'Mozilla/5.0 (compatible; Laravel Http)',
                    'Accept' => '*/*',
                ]);
            }
        };

        $pool = new Pool($client, $requests($files), [
            'concurrency' => 10,
            'fulfilled' => static function ($response, $index) use ($files, &$results): void {
                $fileData = $files[$index];
                $localPath = "legacy/{$fileData['decoded_path']}";

                try {
                    $dir = dirname($localPath);
                    if (!Storage::disk('public')->exists($dir)) {
                        Storage::disk('public')->makeDirectory($dir);
                    }

                    Storage::disk('public')->put($localPath, $response->getBody());

                    $results[$index] = [
                        'success' => true,
                        'local_path' => $localPath,
                        'file_data' => $fileData
                    ];
                } catch (Exception $e) {
                    $results[$index] = [
                        'success' => false,
                        'error' => "Save failed: {$e->getMessage()}",
                        'file_data' => $fileData
                    ];
                }
            },
            'rejected' => static function ($reason, $index) use ($files, &$results): void {
                $fileData = $files[$index];
                $errorMessage = $reason instanceof RequestException
                    ? "HTTP {$reason->getResponse()?->getStatusCode()}"
                    : $reason->getMessage();

                $results[$index] = [
                    'success' => false,
                    'error' => $errorMessage,
                    'file_data' => $fileData
                ];
            },
        ]);

        foreach ($files as $index => $fileData) {
            if (!isset($results[$index])) {
                $localPath = "legacy/{$fileData['decoded_path']}";
                if ($skipExisting && ($existingFiles[$localPath] ?? false)) {
                    $results[$index] = [
                        'success' => true,
                        'skipped' => true,
                        'local_path' => $localPath,
                        'file_data' => $fileData
                    ];
                }
            }
        }

        $promise = $pool->promise();
        $promise->wait();

        return $results;
    }

    private function extractRelativePath(string $url): string
    {
        $parsed = parse_url($url);
        return $parsed['path'] ?? '';
    }

    private function addError(string $type, string $message): void
    {
        if (!isset($this->errors[$type])) {
            $this->errors[$type] = [];
        }
        $this->errors[$type][] = $message;
    }

    private function getLegacyUrl(string $originalUrl, string $host): string
    {
        $pathWithQuery = preg_replace('#^https?://[^/]+#', '', $originalUrl);

        if (!preg_match('#^https?://#', $host)) {
            $host = 'https://'.$host;
        }

        return mb_rtrim($host, '/').$pathWithQuery;
    }
}
