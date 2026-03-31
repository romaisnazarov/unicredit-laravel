<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Repositories;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Tech\Atm\Office\Model\Import;

class ImportRepository
{
    public function __construct(
        protected Import $model
    ) {
    }

    public function save(Model $model): bool
    {
        return $model->save();
    }

    public function platformPagination(): LengthAwarePaginator
    {
        return $this->model::query()
            ->defaultSort('created_at', 'desc')
            ->paginate();
    }

    public function findWithLock(string $id, array $fields = ['*']): ?Import
    {
        return $this->model::query()->select($fields)->where('id', $id)->lockForUpdate()->first();
    }
}
