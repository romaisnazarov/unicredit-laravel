<?php

declare(strict_types=1);

namespace Tech\Various\Content\ContentMigrations;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Tech\Migrator\Services\AbstractMigrate;
use Tech\Migrator\Services\Attachment;
use Tech\Page\Builder\Model\SeoSettings\SeoSetting;

class SeoSettingMigration extends AbstractMigrate
{
    public function __construct(
        protected SeoSetting $seoSetting,
    ) {
    }

    public static function slug(): string
    {
        return 'seo-setting';
    }

    /**
     * @param array<string, mixed>|null $params
     * @return array{items: array<string, mixed>, languages: array<string, mixed>}
     */
    public function createData(?array $params = null): array
    {
        $seoSettings = $this->seoSetting->query()
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('id', $params['params']))
            ->get()
            ->each(function (SeoSetting $setting): void {
                $this->setSeoAttachments($setting);
            });

        return ['items' => $seoSettings->toArray()];
    }

    public function up(?array $data = null): bool
    {
        $items = collect($data['items']);
        $attachments = $this->saveAttachments($data['attachments'] ?? []);
        $attachmentsMap = collect($attachments)->groupBy('key')->map->pluck('id');
        $itemsId = $items->pluck('id')->toArray();
        $itemsDb = $this->seoSetting->query()
            ->whereIn('id', $itemsId)
            ->get();
        $itemsIdDb = $itemsDb
            ->pluck('id')
            ->toArray();
        $itemModel = $this->seoSetting;
        $items->each(static function (array $item) use ($itemModel, $itemsIdDb, $itemsDb): void {
            if (!in_array($item['id'], $itemsIdDb)) {
                $model = new $itemModel();
                $model = $model->mergeFillable(['id']);
                $itemsDb->add($model->create($item));
            } else {
                $id = $item['id'];
                unset($item['id']);
                $itemModel::where('id', $id)->update($item);
            }
        });

        if (!array_key_exists('attachments', $data)) {
            return true;
        }

        foreach ($itemsDb as $item) {
            $key = implode('|', [
                'seo',
                $item->getAttribute('id')
            ]);

            $this->syncAttachments($item, $key, $attachmentsMap);
        }

        return true;
    }

    public function down(?array $data = null): bool
    {
        return true;
    }

    private function setSeoAttachments(SeoSetting $seoSetting): void
    {
        $attachments = $seoSetting->getAttachments()->map(static fn ($attachment) => new Attachment(
            sprintf(
                '%s%s.%s',
                $attachment->getAttribute('path'),
                $attachment->getAttribute('name'),
                $attachment->getAttribute('extension')
            ),
            implode('|', [
                'seo',
                $seoSetting->id
            ]),
            $attachment->getAttribute('original_name'),
            $attachment->getAttribute('group')
        ));

        $attachments->flatten(1)->map(fn ($attachment) => $this->setAttachment($attachment));
    }

    protected function syncAttachments(Model $model, string $key, Collection $attachmentsMap): void
    {
        if ($attachmentsMap->has($key)) {
            $model->attachments()->sync($attachmentsMap->get($key));
        }
    }
}
