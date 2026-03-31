<?php

declare(strict_types=1);

namespace Tech\Various\Content\ContentMigrations;

use Tech\Migrator\Services\AbstractMigrate;
use Tech\Various\Content\Models\Information\InformationTab;
use Tech\Various\Content\Models\Information\InformationTabTranslation;

final class InformationTabMigration extends AbstractMigrate
{
    public function __construct(
        protected InformationTab            $model,
        protected InformationTabTranslation $modelTranslation
    ) {
    }

    public function version(): string
    {
        return '0.0.1';
    }

    public static function slug(): string
    {
        return 'information-tab';
    }

    public function createData(?array $params = null): array
    {
        $items = $this->model::query()
            ->select([
                'id', 'template'
            ])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('id', $params['params']))
            ->get();

        $translations = $this->modelTranslation->query()

            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('information_tab_id', $params['params']))
            ->get();


        return [
            'items' => $items->toArray(),
            'translations' => $translations->map->only([
                'title',
                'information_tab_id',
                'locale',
                'subtitle',
            ])->toArray(),
        ];
    }

    public function up(?array $data = null): bool
    {
        return match ($data['version'] ?? null) {
            default => $this->up_v_0_0_1($data),
        };
    }

    public function down(?array $data = null): bool
    {
        return true;
    }

    public function up_v_0_0_1(?array $data = null): bool
    {
        $items = collect($data['items']);
        $translations = collect($data['translations']);

        $itemsId = $items->pluck('id')->toArray();
        $itemsIdDb = $this->model->query()->select(['id'])->whereIn('id', $itemsId)->get()->pluck('id')->toArray();

        $itemsCreate = $items->whereNotIn('id', $itemsIdDb);
        $itemsUpdate = $items->whereIn('id', $itemsIdDb);

        $itemsCreateTranslations = $translations->whereNotIn('information_tab_id', $itemsIdDb);
        $itemsUpdateTranslations = $translations->whereIn('information_tab_id', $itemsIdDb);

        foreach ($itemsCreate->toArray() as $item) {
            $this->model::query()->create($item);
        }

        foreach ($itemsUpdate->toArray() as $item) {
            $this->model::query()->where('id', $item['id'])->update($item);
        }

        foreach ($itemsCreateTranslations->toArray() as $item) {
            $this->modelTranslation::create($item);
        }

        foreach ($itemsUpdateTranslations->toArray() as $item) {
            unset($item['id'], $items['attachments']);
            $translationModel = $this->modelTranslation::query()
                ->where('locale', $item['locale'])
                ->where('information_tab_id', $item['information_tab_id'])
                ->first();
            if (!$translationModel) {
                continue;
            }

            $translationModel->update($item);
        }

        return true;
    }
}
