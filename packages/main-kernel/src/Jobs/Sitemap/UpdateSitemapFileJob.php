<?php

declare(strict_types=1);

namespace Tech\MainKernel\Jobs\Sitemap;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Psr\SimpleCache\InvalidArgumentException;
use Tech\MainKernel\Services\SitemapService;

class UpdateSitemapFileJob implements ShouldQueue
{
    use Queueable;

    public int $timeout = 300;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
    }

    /**
     * @throws InvalidArgumentException
     */
    public function handle(SitemapService $sitemapService): void
    {
        $sitemapService->generate();
    }
}
