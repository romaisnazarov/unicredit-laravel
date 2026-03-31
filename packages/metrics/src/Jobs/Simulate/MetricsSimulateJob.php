<?php

declare(strict_types=1);

namespace Tech\Metrics\Jobs\Simulate;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Exception;

class MetricsSimulateJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        protected bool $shouldFail = false
    ) {
    }

    public function handle(): void
    {
        // имитация работы джобы
        $duration = rand(30, 50);
        sleep($duration);

        if ($this->shouldFail) {
            throw new Exception("Simulated job failure (MetricsSimulateJob)");
        }
    }
}
