<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Repositories;

use Illuminate\Support\Collection;
use Tech\Auth\Platform\Enums\ExternalRoleSource;
use Tech\Auth\Platform\Models\ExternalRole;

//todo: check need and delete
class ExternalRoleRepository
{
    public function __construct(
        protected ExternalRole $model
    ) {
    }

    public function getBySource(ExternalRoleSource $source, array $fields = ['*']): Collection
    {
        return $this->model::query()->select($fields)->where('source', $source->value)->get();
    }

    public function create(ExternalRole $model): bool
    {
        return $model->save();
    }

    public function getBySourceWithExternalId(array $externalId, ExternalRoleSource $source): Collection
    {
        return $this->model::query()->select(['external_id', 'role_id'])->whereIn('external_id', $externalId)->where('source', $source->value)->get();
    }
}
