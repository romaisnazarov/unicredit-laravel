<?php

declare(strict_types=1);

namespace Tech\MainKernel\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

final class RedirectFromAdminPortMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $adminPort = (int) config('platform.port', 8443);
        $adminDomains = config('platform.available_domains', []);
        $publicUrl = mb_rtrim(config('app.url'), '/');

        $port = (int) $request->header('X-Forwarded-Port', $request->getPort());
        $host = $request->getHost();

        if ($port === $adminPort && !in_array($host, $adminDomains, true)) {
            $redirectUrl = $publicUrl.$request->getRequestUri();

            if (!app()->runningInConsole()) {
                Log::info('[RedirectFromAdminPortMiddleware] Redirecting request', [
                    'host' => $host,
                    'port' => $port,
                    'request_uri' => $request->getRequestUri(),
                    'redirect_to' => $redirectUrl,
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ]);
            }

            return redirect($redirectUrl, 301);
        }

        return $next($request);
    }
}
