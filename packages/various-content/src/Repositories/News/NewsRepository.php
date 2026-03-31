<?php

declare(strict_types=1);

namespace Tech\Various\Content\Repositories\News;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection as SupportCollection;
use Tech\History\Repositories\Contracts\FireHistoryContract;
use Tech\MainKernel\Filters\FilterInterface;
use Tech\Various\Content\Models\News\News;
use Tech\Various\Content\Models\News\NewsTranslation;
use Tech\Various\Content\Platform\Filters\NewsFilter as NewsOrchidFilter;
use Tech\Various\Content\Services\Platform\ModelSaver;
use Throwable;

final readonly class NewsRepository implements FireHistoryContract
{
    public const string ENTITY_NAME = 'news';

    public function __construct(
        private News $model,
        private ModelSaver $modelSaver,
    ) {
    }

    public function findForPlatformEdit(string|News $item): ?News
    {
        if (is_string($item)) {
            $item = $this->model::query()->where('id', $item)->first();
        }

        return $item?->loadMissing(['translation', 'tags' => static fn ($q) => $q->with('tod')]);
    }

    public function platformPaginate(): LengthAwarePaginator
    {
        return $this->model::filtersApply([NewsOrchidFilter::class])
            ->with(['tod.attachments', 'tags' => static fn ($q) => $q->with('tod')])
            ->defaultSort('created_at', 'desc')
            ->paginate();
    }

    /**
     * @param SupportCollection<string, mixed> $data
     *
     * @throws Throwable
     */
    public function saveFromPlatform(News $model, SupportCollection $data, array $seoSetting): News
    {
        $dataForSave = $this->modelSaver->prepareData($data, ['tags'], ['attachments']);
        $syncClosure = $this->modelSaver->makeSyncClosure();
        $news = $this->modelSaver->saveFromPlatform($model, $dataForSave, $syncClosure);
        if ($news->seoSetting) {
            $model->seoSetting->update($seoSetting);
        } else {
            $model->seoSetting()->create($seoSetting);
        }
        return $news;
    }

    public function delete(string|News $item): mixed
    {
        if ($item instanceof News) {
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
            ->select(['id', 'sort', 'active'])
            ->with([
                'translation' => static fn (HasOne|Relation|NewsTranslation $query) => $query->select([
                    'id', 'title', 'short_description', 'description', 'date', 'news_id', 'locale'
                ]),
            ])
            ->where('id', $id)
            ->first()
            ?->toArray();
    }

    /**
     * @return Collection<int, News>
     */
    public function getByFilter(FilterInterface $filter): Collection
    {
        return $this->model::entityFilter($filter)
            ->with(['tod', 'tags' => static fn ($q) => $q->with('tod')])
            ->orderBy('sort')
            ->orderBy(
                NewsTranslation::query()
                    ->select('date')
                    ->whereColumn('news_translations.news_id', 'news.id')
                    ->where('locale', app()->getLocale()),
                'desc'
            )
            ->get();
    }

    /**
     * @return LengthAwarePaginator<News>
     */
    public function getByFilterPaginate(FilterInterface $filter, int $perPage): LengthAwarePaginator
    {
        $query = $this->model::entityFilter($filter)
            ->with(['tod', 'tags' => static fn ($q) => $q->with('tod')]);

        return $this->paginateQuery($query, $perPage);
    }

    /**
     * @return LengthAwarePaginator<News>
     */
    public function getSearchPaginate(array $searchResult, int $perPage, int $page): LengthAwarePaginator
    {
        $ids = $searchResult['ids'] ?? [];
        $total = $searchResult['total'] ?? 0;

        $news = empty($ids)
            ? collect()
            : $this->model::query()
                ->with(['tod', 'tags' => static fn ($q) => $q->with('tod')])
                ->whereIn('id', $ids)
                ->get()
                ->sortBy(static fn ($item) => array_search($item->id, $ids));

        return new LengthAwarePaginator(
            $news,
            $total,
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );
    }

    public function findBySlug(string $slug): ?News
    {
        return $this->model::query()
            ->select([
                'id'
            ])
            ->with(['tags' => static fn (BelongsToMany|Builder $q) => $q->where('active', true)])
            ->withWhereHas(
                'tod',
                static fn (HasOne|NewsTranslation|Builder $q) => $q->with('attachments')
            )
            ->where('slug', $slug)
            ->where('active', true)
            ->first();
    }

    public function getAllRecords(): Collection
    {
        return$this->model::query()
            ->with(['translation_or_default', 'tod'])
            ->get();
    }

    public function getAllActiveRecordsForSitemap()
    {
        return $this->model::query()
            ->select(['slug', 'updated_at'])
            ->where('active', true)
            ->get();
    }

    private function paginateQuery(Builder $query, int $perPage): LengthAwarePaginator
    {
        return $query
            ->with(['tod', 'tags' => static fn ($q) => $q->with('tod')])
            ->orderBy('sort')
            ->orderBy(
                NewsTranslation::query()
                    ->select('date')
                    ->whereColumn('news_translations.news_id', 'news.id')
                    ->where('locale', app()->getLocale()),
                'desc'
            )
            ->paginate($perPage)
            ->appends(request()->except('page'))
            ->onEachSide(5);
    }
}
