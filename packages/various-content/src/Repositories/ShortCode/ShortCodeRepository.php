<?php

declare(strict_types=1);

namespace Tech\Various\Content\Repositories\ShortCode;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Tech\History\Repositories\Contracts\FireHistoryContract;
use Tech\Various\Content\Models\ShortCode\ShortCode;

final class ShortCodeRepository implements FireHistoryContract
{
    public const string ENTITY_NAME = 'short_codes';

    public function __construct(
        private readonly ShortCode $model
    ) {
    }

    public function getEntityName(): string
    {
        return self::ENTITY_NAME;
    }

    public function findRecordById(string $id): ?array
    {
        return $this->model::query()
            ->where('id', $id)
            ->first()
            ?->toArray();
    }

    public function platformPaginate(): LengthAwarePaginator
    {
        return $this->model::query()->paginate();
    }

    public function save(ShortCode $shortCode, array $data): bool
    {
        return $shortCode->fill($data)->save();
    }

    public function getAllAsArray(): array
    {
        return $this->model::query()
            ->select([DB::raw("CONCAT('#', short_code, '#') as short_code"), 'value'])
            ->pluck('value', 'short_code')
            ->toArray();
    }
}
