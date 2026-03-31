<?php

declare(strict_types=1);

namespace Tech\MainKernel\Console\Commands;

use Illuminate\Console\Command;
use Tech\MainKernel\Jobs\Search\SearchReindexJob;
use Tech\MainKernel\Services\LegacyFileMigrationService;

class MigrateLegacyFiles extends Command
{
    protected $signature = 'migrate:legacy-files-xml
                            {file : Path to XML file with files list}
                            {--host= : Base host URL for files}
                            {--limit= : Limit number of files to process}
                            {--with-dev-information : Show warnings and other information after the command is completed }
                            {--skip-existing-files : Skip already downloaded files}';

    protected $description = 'Migrate legacy files from XML Atom feed and update documents with attachments';

    public function handle(LegacyFileMigrationService $service): int
    {
        $files = $this->getFilesFromXml($service);
        if ($files === null) {
            return 1;
        }

        if (empty($files)) {
            $this->warn('No files found in XML');
            return 0;
        }

        $this->info(sprintf('Starting migration of %s files', number_format(count($files))));
        $this->info('Downloading files...');

        $progressBar = $this->output->createProgressBar(count($files));
        $progressBar->start();

        $migrationResult = $service->migrate(
            $files,
            $this->option('host') ?? env('LEGACY_HOST'),
            [
                'skip-existing-files' => $this->option('skip-existing-files'),
            ],
            static function () use ($progressBar): void {
                $progressBar->advance();
            }
        );

        $progressBar->finish();
        $this->newLine(2);

        $this->displayResults($migrationResult);
        SearchReindexJob::dispatch();

        return $migrationResult['results']['files_failed'] > 0 ? 1 : 0;
    }

    private function getFilesFromXml(LegacyFileMigrationService $service): ?array
    {
        $host = $this->option('host') ?? env('LEGACY_HOST');
        if (empty($host)) {
            $this->error('Host not specified');
            return null;
        }

        $xmlPath = $this->argument('file');
        if (!file_exists($xmlPath)) {
            $this->error("XML file not found at: {$xmlPath}");
            return null;
        }

        $xml = simplexml_load_file($xmlPath);
        if ($xml === false) {
            $this->error('Failed to parse XML file');
            return null;
        }

        $files = $service->parseAtomFeed($xml);
        $limit = $this->option('limit') ? (int)$this->option('limit') : null;

        return $limit ? array_slice($files, 0, $limit) : $files;
    }

    private function displayResults(array $migrationResult): void
    {
        $this->displayStatistics($migrationResult['results']);
        $this->displayErrors($migrationResult['errors']);

        if ($this->option('with-dev-information')) {
            $this->displayWarnings($migrationResult['warnings']);
            $this->displayUpdatedAttachments($migrationResult['updated_attachments']);
        }
    }

    private function displayStatistics(array $results): void
    {
        $this->table(
            ['Operation', 'Count'],
            [
                ['Files downloaded', $results['files_downloaded']],
                ['Files skipped (existing)', $results['files_skipped']],
                ['Files excluded (images)', $results['files_excluded']],
                ['Files failed to download', $results['files_failed']],
                ['Documents found', $results['documents_found']],
                ['Documents created', $results['documents_created']],
                ['Attachments updated', $results['attachments_updated']],
                ['Attachments created', $results['attachments_created']],
                ['Attachments skipped', $results['attachments_skipped']],
                ['Legacy URLs saved', $results['legacy_urls_saved'] ?? 0],
            ]
        );
    }

    private function displayErrors(array $errors): void
    {
        if (empty($errors)) {
            $this->info('No errors occurred during migration.');
            return;
        }

        $this->error('Errors occurred during migration:');
        $this->newLine();

        foreach ($errors as $type => $messages) {
            $this->warn("{$type} (".count($messages)."):");

            foreach ($messages as $message) {
                $this->line("  - {$message}");
            }

            $this->newLine();
        }
    }

    private function displayWarnings(array $warnings): void
    {
        if (empty($warnings)) {
            return;
        }

        $this->warn('Warnings during migration:');
        $this->newLine();

        foreach ($warnings as $type => $messages) {
            $this->line("<fg=yellow>{$type} (".count($messages)."):</>");

            $displayMessages = array_slice($messages, 0, 10);
            foreach ($displayMessages as $message) {
                $this->line("  ⚠️  {$message}");
            }

            if (count($messages) > 10) {
                $remaining = count($messages) - 10;
                $this->line("  ... and {$remaining} more");
            }

            $this->newLine();
        }
    }

    private function displayUpdatedAttachments(array $updatedAttachments): void
    {
        if (empty($updatedAttachments)) {
            $this->info('No attachments were updated during migration.');
            return;
        }

        $this->info(sprintf('Updated attachments (%d):', count($updatedAttachments)));
        $this->newLine();

        foreach ($updatedAttachments as $update) {
            $this->line(sprintf(
                '• <comment>%s</comment>: <fg=red>%s</> → <fg=green>%s</>',
                $update['document_title'],
                $update['old_filename'],
                $update['new_filename']
            ));
        }

        $this->newLine();
    }
}
