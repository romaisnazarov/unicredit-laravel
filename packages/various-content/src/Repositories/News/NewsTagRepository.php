<?php

declare(strict_types=1);

namespace Tech\Various\Content\Repositories\News;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection as SupportCollection;
use Tech\History\Repositories\Contracts\FireHistoryContract;
use Tech\Various\Content\Models\News\NewsTag;
use Tech\Various\Content\Models\News\NewsTagTranslation;
use Tech\Various\Content\Services\Platform\ModelSaver;
use Throwable;

final readonly class NewsTagRepository implements FireHistoryContract
{
    public const string ENTITY_NAME = 'news_tag';

    public function __construct(
        private NewsTag $model,
        private ModelSaver $modelSaver,
    ) {
    }

    public function findForPlatformEdit(string|NewsTag $item): ?NewsTag
    {
        if (is_string($item)) {
            $item = $this->model::query()->where('id', $item)->first();
        }

        return $item?->load(['translation']);
    }

    public function platformPaginate(): LengthAwarePaginator
    {
        return $this->model::query()
            ->with(['translation_or_default'])
            ->paginate();
    }

    /**
     * @throws Throwable
     */
    public function saveFromPlatform(NewsTag $model, SupportCollection $data): NewsTag
    {
        $dataForSave = $this->modelSaver->prepareData($data, ['news']);
        $syncClosure = $this->modelSaver->makeSyncClosure();
        return $this->modelSaver->saveFromPlatform($model, $dataForSave, $syncClosure);
    }

    public function delete(string|NewsTag $item): mixed
    {
        if ($item instanceof NewsTag) {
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
            ->select(['id', 'sort', 'active', 'color'])
            ->with([
                'translation' => static fn (HasOne|Relation|NewsTagTranslation $query) => $query->select([
                    'id', 'title', 'news_tag_id', 'locale'
                ]),
            ])
            ->where('id', $id)
            ->first()
            ?->toArray();
    }

    public function getActual(): Collection
    {
        return $this->model::query()
            ->select(['id', 'color'])
            ->where('active', true)
            ->with('tod')
            ->whereHas('news', static fn (Builder $q) => $q->whereHas('tod'))
            ->orderBy('sort')
            ->get();
    }
}
