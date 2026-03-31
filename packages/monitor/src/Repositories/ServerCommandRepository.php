<?php

declare(strict_types=1);

namespace Tech\Monitor\Repositories;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Tech\Monitor\Enums\ServerCommandEnum;
use Tech\Monitor\Enums\ServerCommandStatusEnum;
use Tech\Monitor\Model\ServerCommand;
use Tech\Monitor\Traits\DeleteOnlyLastTrait;

class ServerCommandRepository
{
    use DeleteOnlyLastTrait;

    public function __construct(
        protected ServerCommand $model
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

    public function update(int $id, array $data): bool|int
    {
        return $this->model->where('id', $id)->update($data);
    }


    public function getWaitingCommandByDc(string $dc): Collection
    {
        return $this->model::query()->select('id', 'dc', 'slug')
            ->where('status', ServerCommandStatusEnum::PENDING->value)
            ->where('dc', $dc)
            ->lockForUpdate()
            ->get();
    }

    public function getWaitingCommand(ServerCommandEnum $command, array $dc): Collection
    {
        return $this->model::query()->select('id', 'dc', 'slug')
            ->where('status', ServerCommandStatusEnum::PENDING->value)
            ->where('slug', $command->value)
            ->whereIn('dc', $dc)
            ->get();
    }
}
