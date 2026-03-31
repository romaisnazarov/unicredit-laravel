<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Repositories\Pages;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Tech\History\Repositories\Contracts\FireHistoryContract;
use Tech\Page\Builder\Model\PageBuilders\PageBuilderScript;

final class PageBuilderScriptRepository implements FireHistoryContract
{
    public const string ENTITY_NAME = 'page_builder_script';

    public function __construct(
        private readonly PageBuilderScript $model
    ) {
    }

    public function getPlatformPagination(): LengthAwarePaginator
    {
        return $this->model::query()->with('page')->paginate();
    }

    public function getPlatformPaginationByPageId(string $pageId): LengthAwarePaginator
    {
        return $this->model::query()->where('page_builder_id', $pageId)->with('page')->paginate();
    }

    public function getPlatformPaginationByPageIdWithGlobal(string $pageId): Collection
    {
        return $this->model::query()->where('page_builder_id', $pageId)->orWhereNull('page_builder_id')->get();
    }

    public function save(PageBuilderScript $pageBuilderScript, array $data): bool
    {
        return $pageBuilderScript->fill($data)->save();
    }

    public function delete(string|Model $item): mixed
    {
        if ($item instanceof Model) {
            return $item->delete();
        }

        return $this->model::whereId($item)->delete();
    }

    public function getEntityName(): string
    {
        return self::ENTITY_NAME;
    }

    public function findRecordById(string $id): ?array
    {
        return $this->model::query()
            ->with('page')
            ->where('id', $id)
            ->first()
            ?->toArray();
    }
}
