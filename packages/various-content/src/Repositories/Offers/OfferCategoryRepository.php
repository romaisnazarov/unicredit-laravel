<?php

declare(strict_types=1);

namespace Tech\Various\Content\Repositories\Offers;

use DB;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\LengthAwarePaginator;
use Tech\History\Repositories\Contracts\FireHistoryContract;
use Tech\Various\Content\Models\Offers\OfferCategory;
use Throwable;

final class OfferCategoryRepository implements FireHistoryContract
{
    public const string ENTITY_NAME = 'offer_category';

    public function __construct(
        private OfferCategory $model
    ) {
    }

    public function getBySectionId(string $sectionId)
    {
        return $this->model::query()
            ->with(['translation_or_default'])
            ->select(['id'])
            ->where('page_section_builder_id', $sectionId)
            ->where('active', true)
            ->orderBy('sort')
            ->get();
    }

    public function findForPlatformEdit(string|OfferCategory $item): ?OfferCategory
    {
        if (is_string($item)) {
            $item = $this->model::query()->where('id', $item)->first();
        }

        if ($item === null) {
            return null;
        }

        $item->load(['translation_or_default']);

        return $item;
    }

    /**
     * @return LengthAwarePaginator<OfferCategory>
     */
    public function platformPaginateBySectionId(string $sectionId = null): LengthAwarePaginator
    {
        return $this->model::query()
            ->with(['translation_or_default'])
            ->when($sectionId, static function ($query) use ($sectionId): void {
                $query->where('page_section_builder_id', $sectionId);
            })
            ->defaultSort('created_at')
            ->paginate();
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed>|null $translation
     *
     * @throws Throwable
     */
    public function saveFromPlatform(OfferCategory $model, array $data, array $translation = null): OfferCategory
    {
        return DB::transaction(static function () use ($model, $data, $translation) {
            $model->fill($data)->save();
            if ($translation === null) {
                return $model;
            }

            $model->load('translation');

            if ($model->translation !== null) {
                $model->translation()->update($translation);
            } else {
                $model->translation()->create($translation);
            }

            return $model;
        }, 2);
    }

    public function delete(string|OfferCategory $item): mixed
    {
        if ($item instanceof OfferCategory) {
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
                    'id', 'title', 'offer_category_id', 'locale'
                ]),
            ])
            ->where('id', $id)
            ->first()
            ?->toArray();
    }
}
