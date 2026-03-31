<?php

declare(strict_types=1);

namespace Tech\MainKernel\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Log;

class TestJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        protected string $name = 'empty',
    ) {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::error($this->name);
    }
}
