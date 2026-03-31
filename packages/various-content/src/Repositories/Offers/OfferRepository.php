<?php

declare(strict_types=1);

namespace Tech\Various\Content\Repositories\Offers;

use DB;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\Relation;
use Tech\History\Repositories\Contracts\FireHistoryContract;
use Tech\Various\Content\Models\Offers\Offer;
use Tech\Various\Content\Models\Offers\OfferTranslation;
use Throwable;
use Arr;

final class OfferRepository implements FireHistoryContract
{
    public const string ENTITY_NAME = 'offer';

    public function __construct(
        private Offer $model,
        private OfferTranslation $translation,
    ) {
    }


    public function getByCategoriesId(array $categoriesId)
    {
        return $this->model::query()
            ->with(['translation_or_default' => static function (Relation $relation): void {
                $relation->with(['attachments' => static function (Relation $relation): void {
                    /* $relation->select([
                         'attachments.id',
                         'attachments.name',
                         'attachments.original_name',
                         'attachments.extension',
                         'attachments.size',
                          'attachments.disk',
                         'attachments.sort',
                         'attachments.group',
                         'attachments.path'
                     ]);*/
                }]);
            }])
            ->select(['id', 'active', 'sort', 'type', 'offer_category_id'])
            ->whereIn('offer_category_id', $categoriesId)
            ->where('active', 1)
            ->orderBy('sort')
            ->get();
    }

    public function getForPlatformByCategoryId(string $categoryId)
    {
        return $this->model::query()
            ->with(['translation_or_default'])
            ->select(['id', 'active', 'sort', 'type'])
            ->where('offer_category_id', $categoryId)
            ->orderBy('sort')
            ->get();
    }
    public function findForPlatformEdit(string|Offer $item): ?Offer
    {
        if (is_string($item)) {
            $item = $this->model::query()->where('id', $item)->first();
        }

        if ($item === null) {
            return null;
        }

        return $item;
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed>|null $translationData
     *
     * @throws Throwable
     */
    public function saveFromPlatform(Offer $model, array $data, array $translationData = null): Offer
    {
        return DB::transaction(function () use ($model, $data, $translationData) {
            $model->fill($data)->save();
            if ($translationData === null) {
                return $model;
            }

            $model->load('translation');
            $fillableTranslation = $this->translation->getFillable();

            $type = $model->translation !== null ? 'update' : 'create';

            $model->translation()->$type(Arr::only($translationData, $fillableTranslation));

            if (isset($translationData['attachments']) && $model->translation !== null) {
                $model->translation->attachments()->sync($translationData['attachments']);
            }

            return $model;
        }, 2);
    }

    public function delete(string|Offer $item): mixed
    {
        if ($item instanceof Offer) {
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
            ->select(['id', 'sort', 'active', 'type', 'offer_category_id'])
            ->with([
                'translation' => static fn (HasOne|Relation $query) => $query->select([
                    'id', 'title', 'description', 'offer_id', 'locale'
                ]),
            ])
            ->where('id', $id)
            ->first()
            ?->toArray();
    }
}
