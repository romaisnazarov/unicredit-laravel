<?php

declare(strict_types=1);

namespace Tech\Various\Content\Repositories\Banners;

use DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\LengthAwarePaginator;
use PDPhilip\OpenSearch\Relations\BelongsTo;
use Tech\History\Repositories\Contracts\FireHistoryContract;
use Tech\Various\Content\Models\Banners\Banner;
use Tech\Various\Content\Platform\Filters\BannerFilter;
use Tech\Various\Content\Platform\Filters\SectionFilter;
use Throwable;

final class BannerRepository implements FireHistoryContract
{
    public const string ENTITY_NAME = 'banner';

    public function __construct(
        private Banner $model
    ) {
    }

    public function getAll(): Collection
    {
        return $this->model::query()
            ->with(['translation_or_default'])
            ->get();
    }

    public function findForPlatformEdit(string|Banner $item): ?Banner
    {
        if (is_string($item)) {
            $item = $this->model::query()->where('id', $item)->first();
        }

        if ($item === null) {
            return null;
        }

        return $item->load([
            'translation' => static fn (HasOne|Relation $query) => $query->with('attachments')
        ]);
    }

    /**
     * @return LengthAwarePaginator<Banner>
     */
    public function platformPaginate(): LengthAwarePaginator
    {
        return $this->model::filtersApply([SectionFilter::class, BannerFilter::class])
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
    public function saveFromPlatform(Banner $model, array $data, array $translation = null): Banner
    {
        return DB::transaction(static function () use ($model, $data, $translation) {
            $model->fill($data)->save();
            if ($translation === null) {
                return $model;
            }

            $model->load('translation');

            $attachments = $translation['attachments'] ?? null;

            if ($attachments) {
                unset($translation['attachments']);
            }

            $translationModel = $model->translation;
            if ($translationModel !== null) {
                $translationModel->fill($translation)->save();
            } else {
                $translationModel = $model->translation()->create($translation);
            }

            if ($attachments) {
                $translationModel->attachments()->sync($attachments);
            }

            return $model;
        }, 2);
    }

    public function delete(string|Banner $item): mixed
    {
        if ($item instanceof Banner) {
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
                'translation' => static fn (HasOne|Relation $query) => $query->select([
                    'id', 'title', 'description', 'footnote_description', 'button_link', 'button_caption', 'banner_id', 'locale'
                ]),
                'sections' => static fn (HasOne|Relation $query) => $query->select(['page_section_builder_id']),
            ])
            ->where('id', $id)
            ->first()
            ?->toArray();
    }

    /**
     * @return Collection<int, Banner>
     */
    public function getBySectionId(string $sectionId): Collection
    {
        return $this->model::query()
            ->where('active', true)
            ->withWhereHas(
                'translation_or_default',
                static fn (HasOne|Relation|Builder $q) => $q->withWhereHas('attachments')
            )
            ->withWhereHas(
                'sections',
                static fn (HasOne|Relation|Builder $q) => $q->where('page_section_builder_id', $sectionId)
            )
            ->orderBy('sort')
            ->with(['settingIcon' => static fn (BelongsTo|Relation|Builder $q) => $q->with('translation_or_default')])
            ->get();
    }

    public function getById(array $id): Collection
    {
        return $this->model::query()
            ->select([
                'id',
                'setting_icon_id',
            ])
            ->whereIn('id', $id)
            ->where('active', true)
            ->withWhereHas(
                'translation_or_default',
                static fn (HasOne|Relation|Builder $q) => $q->withWhereHas('attachments')
            )
            ->with(['settingIcon' => static fn (BelongsTo|Relation|Builder $q) => $q->with('translation_or_default')])
            ->get();
    }
}
