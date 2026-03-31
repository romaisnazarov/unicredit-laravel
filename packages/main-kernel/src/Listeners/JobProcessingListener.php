<?php

declare(strict_types=1);

namespace Tech\MainKernel\Listeners;

use Illuminate\Queue\Events\JobProcessing;
use Tech\MainKernel\Traits\JobSendLog;

class JobProcessingListener
{
    use JobSendLog;

    public function __invoke(JobProcessing $event): void
    {
        $this->sendLog($event->job, 'starting');
    }
}
