<?php

declare(strict_types=1);

namespace Tech\Various\Content\Repositories\UniversalCards;

use Arr;
use DB;
use Illuminate\Database\Eloquent\Collection;
use Tech\Various\Content\Models\Offers\Offer;
use Tech\Various\Content\Models\UniversalCards\UniversalCard;
use Tech\Various\Content\Models\UniversalCards\UniversalCardTranslation;

class UniversalCardRepository
{
    public function __construct(
        protected UniversalCard            $model,
        protected UniversalCardTranslation $translation
    ) {
    }

    public function getByCategoriesId(array $categoriesId): Collection
    {
        return $this->model::query()
            ->with(['tod' => static fn ($q) => $q->with('attachments')])
            ->select([
                'id',
                'icon'
            ])
            ->whereIn('universal_card_section_category_id', $categoriesId)
            ->where('active', true)
            ->orderBy('sort')
            ->get();
    }

    public function getForPlatformByCategoryId(string $categoryId): Collection
    {
        return $this->model::query()
            ->with(['translation_or_default'])
            ->select(['id', 'active', 'sort', 'icon'])
            ->where('universal_card_section_category_id', $categoryId)
            ->orderBy('sort')
            ->get();
    }

    public function delete(string|Offer $item): mixed
    {
        if ($item instanceof Offer) {
            return $item->delete();
        }

        return $this->model::whereId($item)->delete();
    }

    public function saveFromPlatform(UniversalCard $model, array $data, ?array $translationData = null): UniversalCard
    {
        return DB::transaction(function () use ($model, $data, $translationData) {
            $model->fill($data)->save();

            if ($translationData === null) {
                return $model;
            }

            $model->load('translation');
            $fillableTranslation = $this->translation->getFillable();

            $translationModel = $model->translation;
            $fillableTranslationData = Arr::only($translationData, $fillableTranslation);
            if ($translationModel !== null) {
                $translationModel->fill($fillableTranslationData)->save();
            } else {
                $translationModel = $model->translation()->create($fillableTranslationData);
            }

            $attachments = $translationData['attachments'] ?? null;
            if ($attachments) {
                $translationModel->attachments()->sync($attachments);
            }

            return $model;
        }, 2);
    }
}
