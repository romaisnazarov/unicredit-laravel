<?php

declare(strict_types=1);

namespace Tech\Monitor\Repositories;

use Illuminate\Pagination\LengthAwarePaginator;
use Tech\Monitor\Model\FailedJob;

class FailedJobRepository
{
    public function __construct(
        protected FailedJob $model
    ) {
    }

    public function platformPaginate(): LengthAwarePaginator
    {
        return $this->model::query()->defaultSort('failed_at', 'desc')->paginate();
    }

    public function count(): int
    {
        return $this->model::query()->count();
    }
}
