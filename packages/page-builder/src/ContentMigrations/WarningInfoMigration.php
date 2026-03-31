<?php

declare(strict_types=1);

namespace Tech\Page\Builder\ContentMigrations;

use Tech\Migrator\Services\AbstractMigrate;
use Tech\Page\Builder\Model\WarningInfo\WarningInfo;
use Tech\Page\Builder\Model\WarningInfo\WarningInfoTranslation;

final class WarningInfoMigration extends AbstractMigrate
{
    public function __construct(
        protected WarningInfo            $warningInfo,
        protected WarningInfoTranslation $warningInfoTranslation
    ) {
    }

    public static function slug(): string
    {
        return 'warning-info';
    }

    public function createData(?array $params = null): array
    {
        $items = $this->warningInfo::query()
            ->select(['id', 'active', 'locales', 'site_section_types'])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('id', $params['params']))
            ->get();

        $translations = $this->warningInfoTranslation->query()
            ->select(['text', 'button', 'locale', 'warning_info_id'])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('warning_info_id', $params['params']))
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
        $itemsIdDb = $this->warningInfo->query()->select(['id'])->whereIn('id', $itemsId)->get()->pluck('id')->toArray();

        $itemsCreate = $items->whereNotIn('id', $itemsIdDb);
        $itemsUpdate = $items->whereIn('id', $itemsIdDb);

        $itemsCreateTranslations = $translations->whereNotIn('warning_info_id', $itemsIdDb);
        $itemsUpdateTranslations = $translations->whereIn('warning_info_id', $itemsIdDb);

        $itemModel = $this->warningInfo;
        $itemsCreate->each(static function (array $item) use ($itemModel): void {
            $model = new $itemModel();
            $model = $model->mergeFillable(['id']);
            $model->fill($item)->save();
        });

        foreach ($itemsUpdate->toArray() as $item) {
            $this->warningInfo::query()->where('id', $item['id'])->update($item);
        }

        foreach ($itemsCreateTranslations->toArray() as $item) {
            $this->warningInfoTranslation::create($item);
        }

        foreach ($itemsUpdateTranslations->toArray() as $item) {
            $translationModel = $this->warningInfoTranslation::query()
                ->where('locale', $item['locale'])
                ->where('warning_info_id', $item['warning_info_id'])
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
