<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class SyncAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->input('sync_password') !== config('app.sync_password')) {
            abort(Response::HTTP_UNAUTHORIZED);
        }

        return $next($request);
    }
}
