<?php

declare(strict_types=1);

namespace Tech\MainKernel\Listeners;

use Illuminate\Queue\Events\JobFailed;
use Tech\MainKernel\Traits\JobSendLog;

class JobFailedListener
{
    use JobSendLog;

    public function __invoke(JobFailed $event): void
    {
        $this->sendLog($event->job, 'failed', $event->exception);
    }
}
