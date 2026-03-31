<?php

declare(strict_types=1);

namespace Tech\MainKernel\Http\Middleware;

use Illuminate\Http\Request;
use Closure;
use Symfony\Component\HttpFoundation\Response;
use Tech\MainKernel\Services\LocalizationService;

final readonly class Localization
{
    public function __construct(private LocalizationService $service)
    {
    }

    /**
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $handledRequest = $this->service->handleRequest($request);

        return $next($handledRequest);
    }
}
