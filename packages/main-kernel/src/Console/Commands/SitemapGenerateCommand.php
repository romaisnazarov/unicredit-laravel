<?php

declare(strict_types=1);

namespace Tech\MainKernel\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Tech\MainKernel\Services\SitemapService;
use Throwable;

class SitemapGenerateCommand extends Command
{
    protected $signature = 'sitemap:generate';
    protected $description = 'Sitemap generate';

    public function __construct(
        private readonly SitemapService $sitemapService,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        try {
            $this->info("\nSitemap generate started!\n");
            $this->sitemapService->generate();

            $this->info("Sitemap generate success! || \n");
            $this->printSummary($this->sitemapService->getSummary());

            return self::SUCCESS;
        } catch (Throwable $e) {
            $errorMessage = sprintf(
                'Sitemap generate failed: %s in %s:%d',
                $e->getMessage(),
                $e->getFile(),
                $e->getLine()
            );

            Log::error($errorMessage, ['exception' => $e]);

            $this->error($errorMessage);
            $this->warn('Check logs for full stack trace.');

            return self::FAILURE;
        }
    }

    private function printSummary(?array $summary): void
    {
        if ($summary === null) {
            return;
        }

        $summaryData = $this->sitemapService->getSummary();

        $this->line("Активных страниц         :  {$summaryData['total_pages']} || \n");
        $this->line("Страниц в pages:links    :  {$summaryData['links_count']} || \n");
        $this->line("Добавлено в sitemap      :  {$summaryData['included']} || \n");
        $this->line("Нет пути (getPath)       :  {$summaryData['skipped_no_path']} || \n");
        $this->line("Плейсхолдеры (OK)        :  {$summaryData['skipped_placeholder']} || \n");
        $this->line("Плейсхолдеры без конфигов:  {$summaryData['skipped_missing_dynamic_config']} || \n");
        $this->line("HTTP ошибки              :  {$summaryData['skipped_http_error']} || \n");
    }
}
