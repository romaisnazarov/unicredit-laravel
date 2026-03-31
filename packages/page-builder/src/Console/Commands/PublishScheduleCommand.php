<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Console\Commands;

use Illuminate\Console\Command;
use Tech\Page\Builder\Services\PublishScheduleService;
use Throwable;

final class PublishScheduleCommand extends Command
{
    protected $signature = 'publish:schedule';

    public function __construct(
        private PublishScheduleService $publishScheduleService
    ) {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @throws Throwable
     */
    public function handle(): void
    {
        $this->publishScheduleService->publishAll();
    }
}
