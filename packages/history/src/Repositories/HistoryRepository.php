<?php

declare(strict_types=1);

namespace Tech\History\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Relation;
use Tech\History\Model\History;

final class HistoryRepository
{
    public function __construct(private History $model)
    {
    }

    /**
     * @param array<string, mixed> $data
     */
    public function save(History $history, array $data): History
    {
        $history->fill($data)->save();
        return $history;
    }

    /**
     * @return LengthAwarePaginator<History>
     */
    public function getPlatformPagination(): LengthAwarePaginator
    {
        return $this->model::query()
            ->with(['user' => static fn (BelongsTo|Relation $q) => $q->select('id', 'email')])
            ->defaultSort('created_at', 'desc')
            ->paginate();
    }

    /**
     * @return LengthAwarePaginator<History>
     */
    public function getPlatformPaginationByEntity(string $entityId, string $entityType, string $locale): LengthAwarePaginator
    {
        return $this->model::query()
            ->with(['user' => static fn (BelongsTo|Relation $q) => $q->select('id', 'email')])
            ->where('historyable_type', $entityType)
            ->where('historyable_id', $entityId)
            ->where('locale', $locale)
            ->defaultSort('created_at', 'desc')
            ->paginate();
    }
}
