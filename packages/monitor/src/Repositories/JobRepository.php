<?php

declare(strict_types=1);

namespace Tech\Monitor\Repositories;

use Illuminate\Pagination\LengthAwarePaginator;
use Tech\Monitor\Model\Job;

class JobRepository
{
    public function __construct(
        protected Job $model
    ) {
    }

    public function platformPaginate(): LengthAwarePaginator
    {
        return $this->model::query()->defaultSort('created_at', 'desc')->paginate();
    }

    public function count(): int
    {
        return $this->model::query()->count();
    }
}
