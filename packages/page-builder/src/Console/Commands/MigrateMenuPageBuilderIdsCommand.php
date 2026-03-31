<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Console\Commands;

use Illuminate\Console\Command;
use Tech\Page\Builder\Model\Menu\Menu;
use Tech\Page\Builder\Services\PageBuilderService;

final class MigrateMenuPageBuilderIdsCommand extends Command
{
    protected $signature = 'menu:migrate-page-builder-ids
                            {--dry-run : Показать что будет сделано без сохранения}
                            {--force : Принудительно обновить все меню}';

    protected $description = 'Заполняет page_builder_id для существующих меню на основе их URL';

    public function handle(PageBuilderService $pageBuilderService): int
    {
        $isDryRun = $this->option('dry-run');
        $isForce = $this->option('force');

        $this->info('=== Миграция page_builder_id для меню ===');
        $this->newLine();

        $menus = Menu::query()
            ->where('active', true)
            ->where(static function ($query) use ($isForce): void {
                if (!$isForce) {
                    $query->whereNull('page_builder_id');
                }
            })
            ->whereNotNull('url')
            ->where('url', '!=', '')
            ->where('url', '!=', '/')
            ->where('url', '!=', '#')
            ->get();

        $this->info("Найдено меню для обработки: {$menus->count()}");
        $this->newLine();

        // getPathToRoutesCached уже возвращает только основные страницы (is_draft_version=false)
        $pathToRoutes = $pageBuilderService->withCache()->getPathToRoutesCached();
        $routeToPageId = array_flip($pathToRoutes);

        $updated = 0;
        $notFound = 0;
        $external = 0;

        $progressBar = $this->output->createProgressBar($menus->count());
        $progressBar->start();

        foreach ($menus as $menu) {
            $url = $menu->url;

            // Пропускаем внешние ссылки
            if (preg_match('/^https?:\/\//', $url)) {
                $external++;
                $progressBar->advance();
                continue;
            }

            // Нормализуем URL для поиска
            $normalizedUrl = $this->normalizeUrlForSearch($url, $pathToRoutes);

            // Ищем страницу по URL
            $pageId = $this->findPageIdByUrl($normalizedUrl, $pathToRoutes, $routeToPageId);

            if ($pageId) {
                if (!$isDryRun) {
                    $menu->page_builder_id = $pageId;
                    $menu->save();
                }
                $updated++;
            } else {
                $notFound++;
                if ($this->output->isVerbose()) {
                    $this->newLine();
                    $this->warn("  Не найдена страница для меню ID: {$menu->id}, URL: {$url}");
                }
            }

            $progressBar->advance();
        }

        $progressBar->finish();
        $this->newLine(2);

        $this->info("Результаты:");
        $this->line("  ✅ Обновлено: {$updated}");
        $this->line("  ❌ Не найдено: {$notFound}");
        $this->line("  🔗 Внешние ссылки (пропущено): {$external}");

        if ($isDryRun) {
            $this->warn("\n⚠️  Режим DRY-RUN: изменения не сохранены");
            $this->info("Запустите без --dry-run для применения изменений");
        }

        return self::SUCCESS;
    }

    private function normalizeUrlForSearch(string $url, array $pathToRoutes): string
    {
        // Удаляем префикс {locale}
        $url = str_replace('/{locale}', '', $url);
        $url = str_replace('{locale}/', '', $url);

        // Удаляем якоря
        $url = preg_replace('/#.*$/', '', $url);

        // Нормализуем слэши
        $url = preg_replace('|/+|', '/', $url);
        $url = mb_trim($url, '/');

        // Добавляем начальный слэш если его нет
        if (!str_starts_with($url, '/')) {
            $url = '/'.$url;
        }

        // Удаляем завершающий слэш
        $url = mb_rtrim($url, '/');
        if (empty($url)) {
            $url = '/';
        }

        return $url;
    }

    private function findPageIdByUrl(string $normalizedUrl, array $pathToRoutes, array $routeToPageId): ?string
    {
        // Прямое совпадение
        if (isset($routeToPageId[$normalizedUrl])) {
            return $routeToPageId[$normalizedUrl];
        }

        // Пробуем с завершающим слэшем
        $urlWithSlash = $normalizedUrl.'/';
        if (isset($routeToPageId[$urlWithSlash])) {
            return $routeToPageId[$urlWithSlash];
        }

        // Ищем по всем путям
        foreach ($pathToRoutes as $pageId => $route) {
            $normalizedRoute = mb_rtrim($route, '/');
            if (empty($normalizedRoute)) {
                $normalizedRoute = '/';
            }

            if ($normalizedRoute === $normalizedUrl || $normalizedRoute.'/' === $normalizedUrl) {
                return $pageId;
            }
        }

        return null;
    }
}
