<?php

declare(strict_types=1);

namespace Tech\MainKernel\Services;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Psr\SimpleCache\InvalidArgumentException;
use SimpleXMLElement;
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;
use Tech\Page\Builder\Repositories\Pages\PageBuilderRepository;
use Tech\Page\Builder\Services\PageBuilderService;

class SitemapService
{
    public const string THROTTLE_FLAG = 'sitemap-generation';
    private array $urls = [];
    private array $incorrectUrls = [];
    private ?array $summary = null;

    public function __construct(
        private readonly PageBuilderRepository $pageBuilderRepository,
        private readonly PageBuilderService    $pageBuilderService,
    ) {
    }

    /**
     * @throws Exception
     * @throws InvalidArgumentException
     */
    public function generate(): void
    {
        $pages = $this->pageBuilderRepository->getActiveForUrlPattern();
        $this->urls = [];
        $this->incorrectUrls = [];

        $routes = $this->pageBuilderService->getPathToRoutesCached();

        $baseUrl = mb_rtrim(config('app.url'), '/');
        $enBaseUrl = $baseUrl.'/en';

        $this->initializeSummary($pages, $routes);

        $this->collectPageUrls($pages, $routes, $baseUrl, $enBaseUrl);
        $this->collectIncorrectPageUrls($baseUrl, $enBaseUrl);
        $this->generateFile();
    }

    public function getSummary(): ?array
    {
        return $this->summary;
    }

    /**
     * Сборка url со всех страниц в бд
     *
     * @param array<string, string> $routes Кешированные маршруты для всех страниц
     * @param string $baseUrl Базовый URL приложения (кешированный)
     * @param string $enBaseUrl Базовый URL для английской версии (кешированный)
     *
     * @throws Exception
     */
    private function collectPageUrls(Collection $pages, array $routes, string $baseUrl, string $enBaseUrl): void
    {
        //false для production, для быстрой генерации
        $validateUrls = config('sitemap.validate_urls', false);

        foreach ($pages as $page) {
            $url = $routes[$page->id] ?? null;

            if (!$url) {
                $this->incrementSummary('skipped_no_path');
                continue;
            }

            if ($this->hasPlaceholder($url)) {
                $handled = $this->completeUrl($url, $page);
                $this->incrementSummary($handled ? 'skipped_placeholder' : 'skipped_missing_dynamic_config');
                continue;
            }

            // HTTP-проверка опциональна и по умолчанию отключена для производительности
            if ($validateUrls) {
                if ($this->checkUrl($url, $page)) {
                    $this->addUrl($url, $page->updated_at->format('Y-m-d H:i:s'), $baseUrl, $enBaseUrl);
                    $this->incrementSummary('included');
                }
            } else {
                // Без проверки просто добавляем URL
                $this->addUrl($url, $page->updated_at->format('Y-m-d H:i:s'), $baseUrl, $enBaseUrl);
                $this->incrementSummary('included');
            }
        }
    }

    /**
     * Добавление переданных url в массив содержащий данные необходимые для генерации файла sitemap
     *
     * @param string $baseUrl Базовый URL приложения (кешированный)
     * @param string $enBaseUrl Базовый URL для английской версии (кешированный)
     */
    private function addUrl(string $loc, ?string $lastmod = null, string $baseUrl = '', string $enBaseUrl = ''): void
    {
        if ($baseUrl === '') {
            $baseUrl = mb_rtrim(config('app.url'), '/');
        }
        if ($enBaseUrl === '') {
            $enBaseUrl = $baseUrl.'/en';
        }

        $data = [
            'loc' => $baseUrl.$loc,
            'lastmod' => $lastmod,
        ];

        if (config('sitemap.enable_alternates')) {
            $data['alternates'] = [
                'en' => $enBaseUrl.$loc,
            ];
        } else {
            $data['alternates'] = [];
        }

        $this->urls[] = $data;
    }

    /**
     * Генерация и сохранение файла sitemap
     *
     * @throws Exception
     */
    private function generateFile(): void
    {
        $xmlString = '<?xml version="1.0" encoding="UTF-8"?>'.
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" '.
            'xmlns:xhtml="http://www.w3.org/1999/xhtml">'.
            '</urlset>';

        $xml = new SimpleXMLElement($xmlString);

        foreach ($this->urls as $urlData) {
            $urlElement = $xml->addChild('url');
            $urlElement->addChild('loc', htmlspecialchars($urlData['loc']));

            if (!empty($urlData['lastmod'])) {
                $urlElement->addChild('lastmod', $urlData['lastmod']);
            }

            if (!empty($urlData['alternates'])) {
                foreach ($urlData['alternates'] as $hreflang => $href) {
                    $link = $urlElement->addChild('link', null, 'http://www.w3.org/1999/xhtml');
                    $link->addAttribute('rel', 'alternate');
                    $link->addAttribute('hreflang', $hreflang);
                    $link->addAttribute('href', $href);
                }

                // добавляем x-default только если есть альтернативы
                $link = $urlElement->addChild('link', null, 'http://www.w3.org/1999/xhtml');
                $link->addAttribute('rel', 'alternate');
                $link->addAttribute('hreflang', 'x-default');
                $link->addAttribute('href', $urlData['loc']);
            }
        }

        $xml->asXML('public/sitemap.xml');
    }

    /**
     * Обработка и сбор в массив динамических url (/path/{slug})
     */
    private function completeUrl(string $url, PageBuilder $page): bool
    {
        preg_match('/\{[a-zA-Z_][a-zA-Z0-9_]*\}/', $url, $match);

        if (empty($match)) {
            return false;
        }

        $routeName = $page->parentPage?->route_name ?? $page->route_name;
        $dynamicRoute = config('sitemap.dynamic_routes.'.$routeName);

        if (empty($dynamicRoute)) {
            return false;
        }

        $repository = app($dynamicRoute['repository_class']);
        $matchValues = $repository->{$dynamicRoute['repository_method']}();

        foreach ($matchValues as $matchValue) {
            $path = str_replace($match[0], $matchValue->{$dynamicRoute['field']}, $url);
            $lastMod = $matchValue->updated_at?->format('Y-m-d H:i:s') ?? null;
            $this->incorrectUrls[$path] = $lastMod;
        }

        return true;
    }

    /**
     * Проверка статуса ссылок на страницы
     *
     * @description При статусе >=400 url и страница идет на исправление
     *
     * @throws Exception
     */
    private function checkUrl(string $url, PageBuilder $page): bool
    {
        if ($this->hasPlaceholder($url)) {
            $handled = $this->completeUrl($url, $page);
            $this->incrementSummary($handled ? 'skipped_placeholder' : 'skipped_missing_dynamic_config');
            return false;
        }

        $request = $this->createRequestThroughThrottle($url);

        try {
            $response = app()->handle($request);
            $status = $response->getStatusCode();
        } catch (Exception $e) {
            Log::warning("SitemapService: ошибка при проверке URL {$url}", [
                'url' => $url,
                'error' => $e->getMessage(),
            ]);
            $this->incrementSummary('skipped_http_error');
            $this->incrementHttpErrorStatus(500);
            return false;
        }

        if ($status >= 400) {
            $this->completeUrl($url, $page);
            $this->incrementSummary('skipped_http_error');
            $this->incrementHttpErrorStatus($status);

            return false;
        }

        return true;
    }

    private function createRequestThroughThrottle(string $url): Request
    {
        $appUrlParsed = parse_url(config('app.url', 'http://localhost'));
        $appHost = $appUrlParsed['host'] ?? 'localhost';
        $isHttps = ($appUrlParsed['scheme'] ?? 'http') === 'https';
        $appPort = isset($appUrlParsed['port'])
            ? (string)$appUrlParsed['port']
            : ($isHttps ? '443' : '80');
        $httpHost = $appHost.($appPort !== '80' && $appPort !== '443' ? ':'.$appPort : '');

        $server = array_merge($_SERVER, [
            'REQUEST_METHOD' => 'GET',
            'REQUEST_URI' => $url,
            'SERVER_NAME' => $appHost,
            'SERVER_PORT' => $appPort,
            'HTTP_HOST' => $httpHost,
            'HTTPS' => $isHttps ? 'on' : null,
            'HTTP_X_FORWARDED_PORT' => $appPort,
            'HTTP_X_INTERNAL_REQUEST' => self::THROTTLE_FLAG,
        ]);

        return Request::create($url, 'GET', ['skip_svg' => 'true'], [], [], $server);
    }

    private function hasPlaceholder(string $path): bool
    {
        return (bool)preg_match('/\{[a-zA-Z_][a-zA-Z0-9_]*\}/', $path);
    }

    /**
     * Добавление исправленных url в массив для генерации файла sitemap
     *
     * @param string $baseUrl Базовый URL приложения (кешированный)
     * @param string $enBaseUrl Базовый URL для английской версии (кешированный)
     */
    private function collectIncorrectPageUrls(string $baseUrl = '', string $enBaseUrl = ''): void
    {
        foreach ($this->incorrectUrls as $url => $lastmod) {
            $this->addUrl($url, $lastmod, $baseUrl, $enBaseUrl);
        }
    }

    /**
     * Инициализация сводки генерации sitemap
     *
     * @param array<string, string> $routes Кешированные маршруты (используются для подсчета links_count)
     */
    private function initializeSummary(Collection $pages, array $routes): void
    {
        $this->summary = [
            'total_pages' => $pages->count(),
            'links_count' => count($routes),
            'included' => 0,
            'skipped_no_path' => 0,
            'skipped_placeholder' => 0,
            'skipped_missing_dynamic_config' => 0,
            'skipped_http_error' => 0,
            'http_errors' => [],
        ];
    }

    private function incrementSummary(string $key): void
    {
        if ($this->summary === null) {
            return;
        }

        if (!array_key_exists($key, $this->summary)) {
            return;
        }

        $this->summary[$key]++;
    }

    private function incrementHttpErrorStatus(int $status): void
    {
        if ($this->summary === null) {
            return;
        }

        $statusKey = (string)$status;
        $this->summary['http_errors'][$statusKey] = ($this->summary['http_errors'][$statusKey] ?? 0) + 1;
    }
}
