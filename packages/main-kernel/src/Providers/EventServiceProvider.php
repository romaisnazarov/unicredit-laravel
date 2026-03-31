<?php

declare(strict_types=1);

namespace Tech\MainKernel\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as SupportEventServiceProvider;
use Illuminate\Queue\Events\JobFailed;
use Illuminate\Queue\Events\JobProcessed;
use Illuminate\Queue\Events\JobProcessing;
use Illuminate\Queue\Events\JobReleasedAfterException;
use Tech\MainKernel\Listeners\JobFailedListener;
use Tech\MainKernel\Listeners\JobProcessedListener;
use Tech\MainKernel\Listeners\JobProcessingListener;
use Tech\MainKernel\Listeners\JobReleasedAfterExceptionListener;

class EventServiceProvider extends SupportEventServiceProvider
{
    protected $listen = [
        JobProcessing::class => [
            JobProcessingListener::class,
        ],
        JobProcessed::class => [
            JobProcessedListener::class,
        ],
        JobReleasedAfterException::class => [
            JobReleasedAfterExceptionListener::class,
        ],
        JobFailed::class => [
            JobFailedListener::class,
        ],
    ];
}
