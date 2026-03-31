<?php

declare(strict_types=1);

namespace Tech\MainKernel\Http\Middleware;

use Closure;

use function view;

class SecureHeadersMiddleware
{
    private array $unwantedHeaderList = [
        'X-Powered-By',
        'server',
    ];

    public function handle($request, Closure $next)
    {
        $nonce = base64_encode(random_bytes(16));

        view()->share('cspNonce', $nonce);

        $response = $next($request);

        $this->removeUnwantedHeaders($response, $this->unwantedHeaderList);

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN', false);
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        $reportToGroup = [
            'group' => 'csp-endpoint',
            'max-age' => 10886400,
            'endpoints' => [
                ['url' => '/csp-report'],
            ],
        ];
        $response->headers->set('Report-To', json_encode([$reportToGroup]), false);

        $csp = $this->addCSPToResponse($nonce, $reportToGroup['group']);
        $response->headers->set('Content-Security-Policy-Report-Only', $csp);

        $crossOriginMode = config('cors.secure_headers_crossorigin');
        if ($crossOriginMode === 'staging' || $crossOriginMode === 'enabled') {
            $coopValue = $crossOriginMode === 'enabled' ? 'same-origin' : 'same-origin-allow-popups';
            $response->headers->set('Cross-Origin-Opener-Policy', $coopValue, false);

            if ($crossOriginMode === 'enabled') {
                $response->headers->set('Cross-Origin-Embedder-Policy', 'require-corp', false);
            }

            $corpValue = $crossOriginMode === 'enabled' ? 'same-origin' : 'same-site';
            $response->headers->set('Cross-Origin-Resource-Policy', $corpValue, false);
        }

        return $response;
    }

    private function removeUnwantedHeaders($response, $headerList): void
    {
        foreach ($headerList as $header) {
            $response->headers->remove($header);
        }
    }

    private function addCSPToResponse(string $nonce, string $reportToGroup = 'csp-endpoint'): string
    {
        $request = request();

        $isAdminPanel = $this->isAdminPanelRequest($request);

        $frameSrc = '';
        if ($isAdminPanel) {
            $frameSrc = "frame-src 'self' data: https://www.youtube.com https://youtube.com https://rutube.ru https://vk.com";
        }

        $cspParts = [
            "default-src 'self'",
            $isAdminPanel
                ? "script-src 'self' 'unsafe-eval' 'unsafe-inline' 'unsafe-hashes'"
                : "script-src 'self' 'nonce-{$nonce}' 'unsafe-eval' 'unsafe-hashes'",
            "style-src 'self' 'unsafe-inline'",
            "img-src 'self' data:",
            $frameSrc,
            "font-src 'self' data:",
            "connect-src 'self'",
            "report-to {$reportToGroup}",
        ];

        return implode('; ', $cspParts).';';
    }

    /**
     * Определяет, является ли запрос админ-панелью
     */
    private function isAdminPanelRequest($request): bool
    {
        $adminDomain = config('platform.domain');
        if ($adminDomain && $request->getHost() === $adminDomain) {
            return true;
        }
        $availableDomains = config('platform.available_domains', []);
        if (!empty($availableDomains) && in_array($request->getHost(), $availableDomains, true)) {
            return true;
        }

        $prefix = config('platform.prefix', '/');
        if ($prefix !== '/' && $request->is(mb_ltrim($prefix, '/').'/*')) {
            return true;
        }

        return (bool) ($request->is('platform/*') || $request->is('admin/*') || $request->is('systems/*'));
    }
}
