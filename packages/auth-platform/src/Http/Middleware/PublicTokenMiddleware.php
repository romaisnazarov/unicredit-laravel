<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Http\Middleware;

use Closure;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Log\Logger;
use Symfony\Component\HttpFoundation\Response;
use Tech\Auth\Platform\Http\Context\PublicAuthContext;
use Tech\Auth\Platform\Services\PublicAuthService;

class PublicTokenMiddleware
{
    public function __construct(
        protected PublicAuthService $publicAuthService,
        protected Logger            $logger,
    ) {
    }

    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!($token = $request->get('tt')) && !($token = $request->cookie('tt'))) {
            return $next($request);
        }

        try {
            $res = $this->publicAuthService->checkExpiredAndGetData($token);

            if ($res) {
                /**
                 * @var $context PublicAuthContext
                 * */
                $context = $request::getContext()->getPublicAuthContext();
                $context->makeLoggedIn($res['u_id']);

                cookie()->queue(cookie()->forever('tt', $token));
            }
        } catch (DecryptException $_) {
            $this->logger->debug('Decrypt Exception', ['exception' => $_->getMessage()]);
        }

        return $next($request);
    }
}
