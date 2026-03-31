<?php

declare(strict_types=1);

namespace Tech\MainKernel\Listeners;

use Illuminate\Queue\Events\JobReleasedAfterException;
use Tech\MainKernel\Traits\JobSendLog;

class JobReleasedAfterExceptionListener
{
    use JobSendLog;

    public function __invoke(JobReleasedAfterException $event): void
    {
        $this->sendLog($event->job, 'released_after_exception');
    }
}
