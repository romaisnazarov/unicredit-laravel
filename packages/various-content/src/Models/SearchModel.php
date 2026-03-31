<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Override;
use Tech\MainKernel\Jobs\Search\SearchBulkDeleteJob;
use Tech\MainKernel\Jobs\Search\SearchIndexJob;
use Tech\Various\Content\Dto\SearchDocumentDto;
use Tech\Various\Content\Enums\SearchType;

/**
 * @method static Builder withSearchAdditionalRelations.
 */
abstract class SearchModel extends Model
{
    public bool $skipSearchIndex = false;
    abstract public static function searchIndex(): string;
    abstract public function searchType(): SearchType;
    abstract public function getLink(): string;
    abstract public function getTitle(): ?string;
    abstract public function isReadyForSearch(): bool;
    abstract public function searchData(): SearchDocumentDto;

    #[Override]
    public function newQuery(): Builder
    {
        $query = parent::newQuery();

        $query->onDelete(static function (Builder $query) {
            $ids = $query->clone()->get(['id'])->pluck('id')->toArray();
            $result = $query->getQuery()->delete();

            if ($result > 0) {
                dispatch(new SearchBulkDeleteJob(get_class(static::getModel()), $ids));
            }

            return $result;
        });

        return $query;
    }

    public static function getAllSearchable(): Collection
    {
        return static::all();
    }

    public function scopeWithSearchAdditionalRelations(Builder $query): Builder
    {
        return $query;
    }

    public function searchResultAdditionalData(): array
    {
        return [];
    }

    protected static function booted(): void
    {
        static::saved(static function (self $model): void {
            if (!$model->skipSearchIndex && !self::shouldSkipSave()) {
                dispatch(new SearchIndexJob($model->fresh()));
            }
        });
    }

    private static function shouldSkipSave(): bool
    {
        if (app()->runningInConsole()) {
            $command = request()->server('argv')[1] ?? null;
            return in_array($command, [
                'migrate',
                'migrate:fresh',
                'migrate:rollback',
                'migrate:refresh',
                'migrate:legacy-files-xml'
            ]);
        }
        return false;
    }

    public static function chunkSearchable(int $chunkSize, callable $callback): void
    {
        static::query()->chunk($chunkSize, $callback);
    }
}
