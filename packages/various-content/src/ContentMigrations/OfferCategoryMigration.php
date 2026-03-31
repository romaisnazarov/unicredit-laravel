<?php

declare(strict_types=1);

namespace Tech\Various\Content\ContentMigrations;

use Tech\Migrator\Services\AbstractMigrate;
use Tech\Various\Content\Models\Offers\OfferCategory;
use Tech\Various\Content\Models\Offers\OfferCategoryTranslation;

final class OfferCategoryMigration extends AbstractMigrate
{
    public function __construct(
        protected OfferCategory            $category,
        protected OfferCategoryTranslation $categoryTranslation,
    ) {
    }

    public static function slug(): string
    {
        return 'offer-category';
    }

    public function createData(?array $params = null): array
    {
        $items = $this->category::query()
            ->select(['id', 'active', 'sort', 'page_section_builder_id'])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('id', $params['params']))
            ->get();

        $translations = $this->categoryTranslation::query()
            ->select(['title', 'offer_category_id', 'locale', 'data'])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('offer_category_id', $params['params']))
            ->get();

        return [
            'items' => $items->toArray(),
            'translations' => $translations->toArray(),
        ];
    }

    public function up(?array $data = null): bool
    {
        $items = collect($data['items']);
        $itemsId = $items->pluck('id')->toArray();
        $itemsIdDb = $this->category->query()
            ->select(['id'])
            ->whereIn('id', $itemsId)
            ->get()
            ->pluck('id')
            ->toArray();
        $itemModel = $this->category;

        $items->each(static function (array $item) use ($itemModel, $itemsIdDb): void {
            if (!in_array($item['id'], $itemsIdDb)) {
                $model = new $itemModel();
                $model = $model->mergeFillable(['id']);
                $model->fill($item)->save();
            } else {
                $id = $item['id'];
                unset($item['id']);
                $itemModel::where('id', $id)->update($item);
            }
        });

        if (!array_key_exists('translations', $data)) {
            return true;
        }

        $languages = collect($data['translations']);
        $languages->each(function (array $item): void {
            $locale = $item['locale'];
            $categoryId = $item['offer_category_id'];
            $updateData = [
                'locale' => $locale,
                'offer_category_id' => $categoryId,
            ];
            unset($item['locale'], $item['offer_category_id']);

            $this->categoryTranslation::updateOrCreate(
                $updateData,
                $item
            );
        });

        return true;
    }

    public function down(?array $data = null): bool
    {
        return true;
    }
}
