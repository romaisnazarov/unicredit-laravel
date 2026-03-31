<?php

declare(strict_types=1);

namespace Tech\MainKernel\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;

class CheckAdminDomainMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $configDomains = config('platform.available_domains');

        $configPort = (int)config('platform.port');

        if (in_array($request->getHost(), $configDomains) && $configPort === $request->getPort()) {
            return $next($request);
        }

        throw HttpException::fromStatusCode(403);
    }
}
