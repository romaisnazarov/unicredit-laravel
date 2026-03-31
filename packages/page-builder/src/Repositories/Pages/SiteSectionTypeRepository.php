<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Repositories\Pages;

use DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\LengthAwarePaginator;
use Tech\History\Repositories\Contracts\FireHistoryContract;
use Tech\MainKernel\Enums\Language;
use Tech\MainKernel\Traits\Cachable;
use Tech\Page\Builder\Model\SiteSectionTypes\SiteSectionType;
use Throwable;

final class SiteSectionTypeRepository implements FireHistoryContract
{
    use Cachable;

    public const string ENTITY_NAME = 'site_section_type';
    public const string CACHE_KEY = 'site_section_type';

    public function __construct(
        private readonly SiteSectionType $model
    ) {
    }

    /**
     * @return Collection<int, SiteSectionType>
     */
    public function getWithTopPages(): Collection
    {
        return $this->withCache(
            prefixForKey: self::CACHE_KEY,
            tags: [self::CACHE_KEY],
        )->getWithTopPagesUncached();
    }

    /**
     * @return Collection<int, SiteSectionType>
     */
    public function getWithTopPagesUncached(): Collection
    {
        return $this->model::query()->with([
            'translation_or_default',
            'top_page' => static function (HasOne|Relation $query): void {
                $query->select(['id', 'site_section_type_id', 'url_pattern']);
            }
        ])
            ->select(['id', 'code'])
            ->where('active', true)
            ->whereHas('top_page')
            ->orderBy('sort')
            ->get();
    }

    /**
     * @param array<int, bool|float|int|string|null> $select
     * @return Collection<int, SiteSectionType>
     */
    public function getAll(array $select = ['id']): Collection
    {
        return $this->model::query()->select($select)->with([
            'translation_or_default' => static function (HasOne|Relation $query): void {
                $query->select(['id', 'title', 'site_section_type_id', 'locale'])
                    ->selectRaw('CASE WHEN locale = \''.app()->getLocale().'\' THEN 1 when locale = \''.config('app.default_locale').'\' then 2 else 3 end s ');//todo
            }])->get();
    }

    /**
     * @return LengthAwarePaginator<SiteSectionType>
     */
    public function platformPaginate(): LengthAwarePaginator
    {
        return $this->model::query()
            ->with(['translation_or_default'])
            ->defaultSort('created_at', 'desc')
            ->paginate();
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed>|null $translation
     *
     * @throws Throwable
     */
    public function saveFromPlatform(SiteSectionType $model, array $data, array $translation = null): SiteSectionType
    {
        return DB::transaction(static function () use ($model, $data, $translation) {
            $model->fill($data)->save();
            if ($translation === null) {
                return $model;
            }

            if ($model->translation) {
                $model->translation()->update($translation);
            } else {
                $model->translation()->create($translation);
            }

            return $model;
        }, 2);
    }

    public function delete(string|SiteSectionType $item): mixed
    {
        if ($item instanceof SiteSectionType) {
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
            ->select(['id', 'code', 'sort'])
            ->with(['translation' => static function (HasOne|Relation $query): void {
                $query->select(['id', 'title', 'site_section_type_id', 'locale']);
            }])
            ->where('id', $id)
            ->first()
            ?->toArray();
    }

    /**
     * @phpstan-param array<string, array{m: array{id: string, ...}, t: list<array{locale: value-of<Language>, ...}>}> $data
     */
    public function insertWithLang(array $data): void
    {
        foreach ($data as $item) {
            $model = new $this->model();
            $model = $model->mergeFillable(['id']);
            $model->fill($item['m'])->save();

            foreach ($item['t'] as $translation) {
                $model->translation()->create($translation);
            }
        }
    }
}
