<?php

declare(strict_types=1);

namespace Tech\MainKernel\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Tech\Auth\Platform\Events\KeyExpiredEvent;

class CheckAdminSessionMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $pathInfo = $request->getPathInfo();

        if ($pathInfo === '/' || $pathInfo === '' || $pathInfo === '/login') {
            return $next($request);
        }

        $sessionId = $request->cookie(config('session.cookie'));

        if (!empty($sessionId) && !Auth::check()) {
            event(new KeyExpiredEvent($pathInfo, 'Auth key expired or invalid session'));
        }

        return $next($request);
    }
}
