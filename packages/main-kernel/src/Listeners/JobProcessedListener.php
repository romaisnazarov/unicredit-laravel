<?php

declare(strict_types=1);

namespace Tech\MainKernel\Listeners;

use Illuminate\Queue\Events\JobProcessed;
use Tech\MainKernel\Traits\JobSendLog;

class JobProcessedListener
{
    use JobSendLog;

    public function __invoke(JobProcessed $event): void
    {
        $this->sendLog($event->job, 'success');
    }
}
