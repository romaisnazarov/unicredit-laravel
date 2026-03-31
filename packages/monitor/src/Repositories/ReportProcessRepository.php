<?php

declare(strict_types=1);

namespace Tech\Monitor\Repositories;

use Illuminate\Pagination\LengthAwarePaginator;
use Tech\Monitor\Model\ReportProcess;
use Tech\Monitor\Traits\DeleteOnlyLastTrait;

class ReportProcessRepository
{
    use DeleteOnlyLastTrait;

    public function __construct(
        protected ReportProcess $model
    ) {
    }

    public function platformPaginate(): LengthAwarePaginator
    {
        return $this->model::query()->defaultSort('created_at', 'desc')->paginate();
    }

    public function multiInsert(array $processes): bool
    {
        return $this->model->insert($processes);
    }
}
