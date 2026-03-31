<?php

declare(strict_types=1);

namespace Tech\Monitor\Services;

use Tech\MainKernel\Traits\Cachable;
use Tech\Monitor\Repositories\FailedJobRepository;
use Tech\Monitor\Repositories\JobRepository;

class JobService
{
    use Cachable;
    public const string CACHE_KEY = 'jobs';
    public function __construct(
        protected JobRepository $jobRepository,
        protected FailedJobRepository $failedJobRepository,
    ) {
    }

    public function countWaitingJobs(): int
    {
        return $this->jobRepository->count();
    }
    public function countFailedJobs(): int
    {
        return $this->failedJobRepository->count();
    }
}
