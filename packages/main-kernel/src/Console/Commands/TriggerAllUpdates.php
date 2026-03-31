<?php

declare(strict_types=1);

namespace Tech\MainKernel\Console\Commands;

use Illuminate\Console\Command;
use Tech\MainKernel\Repositories\ContentChangeRepository;
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Model\SeoSettings\SeoSetting;

class TriggerAllUpdates extends Command
{
    protected $signature = 'content:trigger-all-updates
        {--chunk=1000 : Размер чанка для обработки}
        {--dry-run : Только показать что будет сделано}';

    protected $description = 'Trigger update events for all pages, sections and SEO settings';

    public function handle(ContentChangeRepository $contentChangeRepository)
    {
        $this->info('Начинаем массовое обновление всех записей...');

        if ($this->option('dry-run')) {
            $this->info('=== DRY RUN MODE - изменения не будут сохранены ===');
        }

        $chunkSize = (int)$this->option('chunk');

        // 1. СНАЧАЛА основные страницы (без copy_id)
        $this->info('Обработка основных страниц (без copy_id)...');
        $mainPagesCount = PageBuilder::whereNull('copy_id')->count();
        $this->info("Основных страниц: {$mainPagesCount}");

        if (!$this->option('dry-run')) {
            PageBuilder::whereNull('copy_id')->chunk($chunkSize, static function ($pages) use ($contentChangeRepository): void {
                foreach ($pages as $page) {
                    $page->touch();
                    $contentChangeRepository->saveChange(
                        class_basename(PageBuilder::class),
                        $page->id,
                        'page-builder',
                        'updated'
                    );
                }
            });
        }

        // 2. ПОТОМ версии страниц (с copy_id)
        $this->info('Обработка версий страниц (с copy_id)...');
        $versionPagesCount = PageBuilder::whereNotNull('copy_id')->count();
        $this->info("Версий страниц: {$versionPagesCount}");

        if (!$this->option('dry-run')) {
            PageBuilder::whereNotNull('copy_id')->chunk($chunkSize, static function ($pages) use ($contentChangeRepository): void {
                foreach ($pages as $page) {
                    $page->touch();
                    $contentChangeRepository->saveChange(
                        class_basename(PageBuilder::class),
                        $page->id,
                        'page-builder',
                        'updated'
                    );
                }
            });
        }

        // 3. Все секции
        $this->info('Обработка секций...');
        $sectionsCount = PageSectionBuilder::count();
        $this->info("Всего секций: {$sectionsCount}");

        if (!$this->option('dry-run')) {
            PageSectionBuilder::chunk($chunkSize, static function ($sections) use ($contentChangeRepository): void {
                foreach ($sections as $section) {
                    $section->touch();
                    $contentChangeRepository->saveChange(
                        PageSectionBuilder::class,
                        $section->id,
                        'page-section',
                        'updated'
                    );
                }
            });
        }

        // 4. Все SEO настройки
        $this->info('Обработка SEO настроек...');
        $seoCount = SeoSetting::count();
        $this->info("Всего SEO настроек: {$seoCount}");

        if (!$this->option('dry-run')) {
            SeoSetting::chunk($chunkSize, static function ($seoSettings) use ($contentChangeRepository): void {
                foreach ($seoSettings as $seo) {
                    $seo->touch();
                    $contentChangeRepository->saveChange(
                        class_basename(SeoSetting::class),
                        $seo->id,
                        'seo-setting',
                        'updated'
                    );
                }
            });
        }

        $this->info("\nГотово! Созданы записи для миграций:");
        $this->info("- Основных страниц: {$mainPagesCount}");
        $this->info("- Версий страниц: {$versionPagesCount}");
        $this->info("- Секций: {$sectionsCount}");
        $this->info("- SEO настроек: {$seoCount}");

        if ($this->option('dry-run')) {
            $this->info('=== DRY RUN: изменения не были сохранены ===');
        }

        return 0;
    }
}
