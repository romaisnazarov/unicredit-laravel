<?php

declare(strict_types=1);

namespace Tech\MainKernel\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Orchid\Platform\Http\Middleware\Access;
use Tech\Auth\Platform\Events\AccessDeniedEvent;

class AccessMiddleware extends Access
{
    public function handle(Request $request, Closure $next, string $permission = 'platform.index')
    {
        $response = parent::handle($request, $next);

        if ($response->getStatusCode() === 403 && auth()->check()) {
            $user = auth()->user();
            $message = "User {$user->email} has no permission to {$request->getPathInfo()}";
            event(new AccessDeniedEvent($user->email, $message));
        }

        return $response;
    }
}
