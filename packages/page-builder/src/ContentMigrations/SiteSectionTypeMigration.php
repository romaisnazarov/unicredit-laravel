<?php

declare(strict_types=1);

namespace Tech\Page\Builder\ContentMigrations;

use Tech\Migrator\Services\AbstractMigrate;
use Tech\Page\Builder\Model\SiteSectionTypes\SiteSectionType;
use Tech\Page\Builder\Model\SiteSectionTypes\SiteSectionTypeTranslation;

class SiteSectionTypeMigration extends AbstractMigrate
{
    public function __construct(
        protected SiteSectionType $sectionType,
        protected SiteSectionTypeTranslation $sectionTypeTranslation
    ) {
    }

    public static function slug(): string
    {
        return 'site-section-type';
    }

    public function createData(?array $params = null): array
    {
        $items = $this->sectionType::query()
            ->select(['id', 'code', 'active', 'sort'])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('id', $params['params']))
            ->get();

        $translations = $this->sectionTypeTranslation->query()
            ->select(['title', 'site_section_type_id', 'locale'])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('site_section_type_id', $params['params']))
            ->get();

        return [
            'items' => $items->toArray(),
            'translations' => $translations->toArray(),
        ];
    }

    public function up(?array $data = null): bool
    {
        $items = collect($data['items']);
        $translations = collect($data['translations']);

        $itemsId = $items->pluck('id')->toArray();
        $itemsIdDb = $this->sectionType
            ->query()
            ->whereIn('id', $itemsId)
            ->pluck('id')
            ->toArray();

        $itemsCreate = $items->whereNotIn('id', $itemsIdDb);
        $itemsUpdate = $items->whereIn('id', $itemsIdDb);

        $itemsCreateTranslations = $translations->whereNotIn('site_section_type_id', $itemsIdDb);
        $itemsUpdateTranslations = $translations->whereIn('site_section_type_id', $itemsIdDb);

        $itemModel = $this->sectionType;
        $itemsCreate->each(static function (array $item) use ($itemModel): void {
            $model = new $itemModel();
            $model = $model->mergeFillable(['id']);
            $model->fill($item)->save();
        });

        foreach ($itemsUpdate->toArray() as $item) {
            $this->sectionType::query()->where('id', $item['id'])->update($item);
        }

        foreach ($itemsCreateTranslations->toArray() as $item) {
            $this->sectionTypeTranslation::create($item);
        }

        foreach ($itemsUpdateTranslations->toArray() as $item) {
            $translationModel = $this->sectionTypeTranslation::query()
                ->where('locale', $item['locale'])
                ->where('site_section_type_id', $item['site_section_type_id'])
                ->first();

            if (!$translationModel) {
                continue;
            }

            $translationModel->update($item);
        }

        return true;
    }

    public function down(?array $data = null): bool
    {
        return true;
    }
}
