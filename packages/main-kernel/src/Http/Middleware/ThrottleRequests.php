<?php

declare(strict_types=1);

namespace Tech\MainKernel\Http\Middleware;

use Illuminate\Routing\Exceptions\MissingRateLimiterException;
use Illuminate\Routing\Middleware\ThrottleRequests as BaseThrottleRequests;
use Illuminate\Http\Request;
use Closure;

class ThrottleRequests extends BaseThrottleRequests
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param int $maxAttempts
     * @param int $decayMinutes
     * @param string $prefix
     *
     * @throws MissingRateLimiterException
     */
    public function handle($request, Closure $next, $maxAttempts = 60, $decayMinutes = 1, $prefix = '')
    {
        if ($request->header('X-Internal-Request') === 'sitemap-generation') {
            return $next($request);
        }

        return parent::handle($request, $next, $maxAttempts, $decayMinutes, $prefix);
    }
}
