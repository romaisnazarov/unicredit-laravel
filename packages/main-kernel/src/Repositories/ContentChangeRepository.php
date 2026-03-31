<?php

declare(strict_types=1);

namespace Tech\MainKernel\Repositories;

use Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Tech\Various\Content\Models\ContentChange;

class ContentChangeRepository
{
    public function getSavedChange(string $modelClass, string $modelId): ?ContentChange
    {
        return ContentChange::unprocessed()->where('model_class', $modelClass)
            ->where('model_id', $modelId)
            ->first();
    }

    public function saveChange(string $modelClass, string $modelId, string $slug, string $action): void
    {
        $existingChange = $this->getSavedChange($modelClass, $modelId);

        if (!$existingChange) {
            ContentChange::create([
                'user_id' => Auth::id() ?? null,
                'model_class' => $modelClass,
                'model_id' => $modelId,
                'slug' => $slug,
                'action' => $action
            ]);
            return;
        }

        if ($action === 'deleted') {
            $existingChange->delete();
            return;
        }

        $existingChange->update([
            'model_class' => $modelClass,
            'model_id' => $modelId,
            'slug' => $slug,
            'action' => $action,
        ]);
    }

    public function markAsProcessed(array $ids): void
    {
        ContentChange::whereIn('id', $ids)->update(['processed_at' => now()]);
    }

    public function getUnprocessed(?int $userId = null, bool $system = false, bool $force = false): Collection
    {
        if ($force) {
            $query = ContentChange::query()->orderBy('created_at', 'desc');
        } else {
            $query = ContentChange::unprocessed()->orderBy('created_at', 'desc');
        }


        if ($userId) {
            $query->where('user_id', $userId);
        } elseif ($system) {
            $query->whereNull('user_id')
                ->whereDate('created_at', now()->toDateString());
        }

        return $query->get();
    }

    public function getPaginateChanges(?int $userId = null, int $perPage = 15): LengthAwarePaginator
    {
        $query = ContentChange::with(['user' => static function ($query): void {
            $query->select('id', 'name');
        }])->orderBy('created_at', 'desc');

        if ($userId) {
            $query->where('user_id', $userId);
        }

        return $query->paginate($perPage);
    }

    public function deleteProcessedChanges(?int $userId = null): void
    {
        ContentChange::processed()->when($userId, static function (Builder $query) use ($userId): void {
            $query->where('user_id', $userId);
        })->delete();
    }

    public function markChangesBySlugAsProcessed(string $slug, ?int $userId = null): void
    {
        ContentChange::unprocessed()
            ->when($userId, static function (Builder $query) use ($userId): void {
                $query->where('user_id', $userId);
            })->where('slug', $slug)->update(['processed_at' => now()]);
        ;
    }
}
