<?php

declare(strict_types=1);

namespace Tech\Various\Content\ContentMigrations;

use Illuminate\Support\Collection;
use Tech\Migrator\Services\AbstractMigrate;
use Tech\Migrator\Services\Attachment;
use Tech\Various\Content\Models\Information\InformationItem;
use Tech\Various\Content\Models\Information\InformationItemTranslation;

final class InformationItemMigration extends AbstractMigrate
{
    public function __construct(
        protected InformationItem            $model,
        protected InformationItemTranslation $modelTranslation
    ) {
    }

    public function version(): string
    {
        return '0.0.1';
    }

    public static function slug(): string
    {
        return 'information-item';
    }

    public function createData(?array $params = null): array
    {
        $filterIds = $params['params'] ?? [];

        [$informationId, $tabId, $ids] = $this->parseFilterParameters($filterIds);

        $items = $this->model::query()
            ->select([
                'id',
                'active',
                'type',
                'sort',
                'information_id',
                'information_tab_id',
                'template'
            ])
            ->when($informationId !== null, static function ($q) use ($informationId, $tabId): void {
                $q->where('information_id', $informationId);

                $q->unless($tabId === null, static fn ($q) => $q->where('information_tab_id', $tabId));
            })
            ->unless(empty($ids), static fn ($q) => $q->whereIn('id', $ids))
            ->get();

        $itemIds = $items->pluck('id')->toArray();

        $translations = $this->modelTranslation->query()
            ->with(['attachments'])
            ->whereIn('information_item_id', $itemIds)
            ->get();

        $attachments = $translations->flatMap(static fn (InformationItemTranslation $translation) => $translation->getAttribute('attachments')->map(static fn ($attachment) => new Attachment(
            sprintf(
                '%s%s.%s',
                $attachment->getAttribute('path'),
                $attachment->getAttribute('name'),
                $attachment->getAttribute('extension')
            ),
            implode('|', [
                'translation',
                $translation->getAttribute('locale'),
                $translation->getAttribute('information_item_id')
            ]),
            $attachment->getAttribute('original_name'),
            $attachment->getAttribute('group')
        )));

        $attachments->map(fn ($attachment) => $this->setAttachment($attachment));

        return [
            'items' => $items->toArray(),
            'translations' => $translations->map->only([
                'data',
                'information_item_id',
                'locale',
                'settings',
                'content',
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
        $items = collect($data['items'] ?? []);
        $translations = collect($data['translations'] ?? []);

        //тут мы получили все файлы с готовыми id для sync
        $attachments = $this->saveAttachments($data['attachments'] ?? []);

        //сделали мапу чтобы удобно было вытащить id файлов
        $attachmentsMap = collect($attachments)->groupBy('key')->map->pluck('id');

        $itemsId = $items->pluck('id')->toArray();
        $itemsIdDb = $this->model->query()->select(['id'])->whereIn('id', $itemsId)->get()->pluck('id')->toArray();

        $itemsCreate = $items->whereNotIn('id', $itemsIdDb);
        $itemsUpdate = $items->whereIn('id', $itemsIdDb);

        foreach ($itemsCreate->toArray() as $item) {
            $this->model::query()->create($item);
        }

        foreach ($itemsUpdate->toArray() as $item) {
            $this->model::query()->where('id', $item['id'])->update($item);
        }

        foreach ($translations->toArray() as $item) {
            unset($item['id'], $items['attachments']);

            $translationModel = $this->modelTranslation::updateOrCreate([
                'locale' => $item['locale'],
                'information_item_id' => $item['information_item_id']
            ], $item);

            $key = implode('|', [
                'translation',
                $translationModel->getAttribute('locale'),
                $translationModel->getAttribute('information_item_id')
            ]);

            $this->syncAttachments($translationModel, $key, $attachmentsMap);
        }

        return true;
    }

    protected function syncAttachments(\Illuminate\Database\Eloquent\Model $model, string $key, Collection $attachmentsMap): void
    {
        if ($attachmentsMap->has($key)) {
            $model->attachments()->sync($attachmentsMap->get($key));
        }
    }

    /**
     * Парс информации из команды
     *
     * Если первый параметр info, то последующие два - information_id и information_tab_id
     * Пример передачи параметров --params=info,019614b4-33ba-70db-a793-0c68ab1c8825,019614b6-3466-7025-b8b6-3162fbd99e61
     */
    private function parseFilterParameters(array $filterIds): array
    {
        $informationId = null;
        $tabId = null;
        $ids = [];

        if (!empty($filterIds)) {
            if ($filterIds[0] === 'info') {
                $informationId = $filterIds[1] ?? null;
                $tabId = $filterIds[2] ?? null;
            } else {
                $ids = $filterIds;
            }
        }

        return [$informationId, $tabId, $ids];
    }
}
