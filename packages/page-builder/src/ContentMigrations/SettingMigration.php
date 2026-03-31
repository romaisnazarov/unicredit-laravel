<?php

declare(strict_types=1);

namespace Tech\Page\Builder\ContentMigrations;

use Illuminate\Support\Collection;
use Orchid\Attachment\Models\Attachment;
use Tech\Migrator\Services\AbstractMigrate;
use Tech\Migrator\Services\Attachment as MigratorAttachment;
use Tech\Page\Builder\Enums\SettingType;
use Tech\Page\Builder\Model\Settings\Setting;
use Tech\Page\Builder\Model\Settings\SettingTranslation;

final class SettingMigration extends AbstractMigrate
{
    public function __construct(
        protected Setting $setting,
        protected SettingTranslation $settingTranslation
    ) {
    }

    public static function slug(): string
    {
        return 'setting';
    }

    public function createData(?array $params = null): array
    {
        $items = $this->setting::query()
            ->select(['id', 'code', 'type'])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('id', $params['params']))
            ->get();

        /** @var Collection<int, SettingTranslation> $translations */
        $translations = $this->settingTranslation
            ->query()->select(['value', 'locale', 'setting_id'])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('setting_id', $params['params']))
            ->get();

        $translationsForAttachments = $this->settingTranslation
            ->query()
            ->select('id', 'value', 'locale', 'setting_id')
            ->whereRelation('setting', 'type', SettingType::ATTACHMENT->value)
            ->get();

        $attachmentIdsByHash = $translationsForAttachments
            ->mapWithKeys(static function (SettingTranslation $item, int $key) {
                if (empty($item->value['value']) || !is_numeric($item->value['value'])) {
                    return null;
                }

                $newKey =  implode('|', [
                    'translation',
                    $item->locale,
                    $item->setting_id
                ]);

                return [$newKey => (int) $item->value['value']];
            })
            ->filter();

        if ($attachmentIdsByHash->isNotEmpty()) {
            $attachments = Attachment::query()->whereIn('id', $attachmentIdsByHash)->get()->keyBy('id');

            $migratorAttachments = $attachmentIdsByHash->map(static function ($attachmentId, string $hash) use ($attachments) {
                /** @var Attachment $attachment */
                $attachment = $attachments->get($attachmentId);
                if ($attachment === null) {
                    return null;
                }

                return new MigratorAttachment(
                    sprintf(
                        '%s%s.%s',
                        $attachment->getAttribute('path'),
                        $attachment->getAttribute('name'),
                        $attachment->getAttribute('extension')
                    ),
                    $hash,
                    $attachment->getAttribute('original_name'),
                    $attachment->getAttribute('group')
                );
            });

            $migratorAttachments->flatten(1)->map(fn (MigratorAttachment $attachment) => $this->setAttachment($attachment));
        }

        return [
            'items' => $items->toArray(),
            'languages' => $translations->toArray(),
        ];
    }

    public function up(?array $data = null): bool
    {
        $items = collect($data['items']);
        $itemsId = $items->pluck('id')->toArray();
        $itemsIdDb = $this->setting->query()
            ->select(['id'])
            ->whereIn('id', $itemsId)
            ->get()
            ->pluck('id')
            ->toArray();
        $itemModel = $this->setting;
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

        $attachmentsMap = null;
        if (!empty($data['attachments'])) {
            $attachments = $this->saveAttachments($data['attachments'] ?? []);
            $attachmentsMap = collect($attachments)->pluck('id', 'key');
        }

        $languages = collect($data['languages']);
        $languages->each(function (array $item) use ($attachmentsMap): void {
            $locale = $item['locale'];
            $settingId = $item['setting_id'];
            unset($item['locale'], $item['setting_id']);

            //attachments
            $key = implode('|', [
                'translation',
                $locale,
                $settingId
            ]);
            $attachmentId = $attachmentsMap?->get($key);
            if ($attachmentId !== null) {
                $item['value']['value'] = $attachmentId;
            }


            $this->settingTranslation::updateOrCreate([
                'locale' => $locale,
                'setting_id' => $settingId,
            ], $item);
        });

        return true;
    }

    public function down(?array $data = null): bool
    {
        return true;
    }
}
