<?php

declare(strict_types=1);

namespace Tech\Various\Content\ContentMigrations;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection as SupportCollection;
use Tech\Migrator\Services\AbstractMigrate;
use Tech\Migrator\Services\Attachment;
use Tech\Various\Content\Models\Partner\Partner;
use Tech\Various\Content\Models\Partner\PartnerTranslation;

final class PartnerMigration extends AbstractMigrate
{
    public function __construct(
        protected Partner            $item,
        protected PartnerTranslation $itemTranslation
    ) {
    }

    public static function slug(): string
    {
        return 'partners';
    }

    public function createData(?array $params = null): array
    {
        $items = $this->item::query()
            ->select([
                'id',
                'active',
                'sort',
            ])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('id', $params['params']))
            ->get();

        $translations = $this->itemTranslation->query()
            ->with('attachments')
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('partner_id', $params['params']))
            ->get();


        $translationsFields = $translations->map->only([
            'title',
            'partner_id',
            'locale'
        ])->toArray();

        $this->setAttachments($translations);

        return [
            'items' => $items->toArray(),
            'translations' => $translationsFields,
        ];
    }

    private function setAttachments(Collection $translations): void
    {
        //тут изначально мы собираем все файлы модели Attachment
        $attachments = $translations->map(
            static fn (PartnerTranslation $translation) => $translation->attachments->map(static fn ($attachment) => new Attachment(
                //путь можно не трогать, оставить как есть
                sprintf(
                    '%s%s.%s',
                    $attachment->path,
                    $attachment->name,
                    $attachment->extension
                ), //это ключ, по которому можно найти нужный элементы при исполнении миграции
                implode('|', [
                    'translation',
                    $translation->locale,
                    $translation->partner_id
                ]),
                $attachment->original_name,
                $attachment->group
            ))
        );

        //все что мы получили, необходимо запихнуть в метод setAttachment
        $attachments->flatten(1)->map(fn ($attachment) => $this->setAttachment($attachment));
    }

    public function up(?array $data = null): bool
    {
        $items = collect($data['items']);
        $translations = collect($data['translations']);

        //тут мы получили все файлы с готовыми id для sync
        $attachments = $this->saveAttachments($data['attachments'] ?? []);

        //сделали мапу чтобы удобно было вытащить id файлов
        $attachmentsMap = collect($attachments)->groupBy('key')->map->pluck('id');

        $itemsId = $items->pluck('id')->toArray();
        $itemsIdDb = $this->item->query()->select(['id'])->whereIn('id', $itemsId)->get()->pluck('id')->toArray();

        $itemsCreate = $items->whereNotIn('id', $itemsIdDb);
        $itemsUpdate = $items->whereIn('id', $itemsIdDb);

        $itemsCreateTranslations = $translations->whereNotIn('partner_id', $itemsIdDb);
        $itemsUpdateTranslations = $translations->whereIn('partner_id', $itemsIdDb);

        $this->item::insert($itemsCreate->toArray());

        foreach ($itemsUpdate->toArray() as $item) {
            $this->item::query()->where('id', $item['id'])->update($item);
        }

        foreach ($itemsCreateTranslations->toArray() as $item) {
            $translationModel = $this->itemTranslation::create($item);

            //готовим ключ, по которому мы найдем ве id файлов
            $key = implode('|', [
                'translation',
                $translationModel->getAttribute('locale'),
                $translationModel->getAttribute('partner_id')
            ]);

            //метод синкает файлы
            $this->syncAttachments($translationModel, $key, $attachmentsMap);
        }

        foreach ($itemsUpdateTranslations->toArray() as $item) {
            $translationModel = $this->itemTranslation::query()
                ->where('locale', $item['locale'])
                ->where('partner_id', $item['partner_id'])
                ->first();
            if (!$translationModel) {
                continue;
            }

            $translationModel->update($item);

            $key = implode('|', [
                'translation',
                $translationModel->getAttribute('locale'),
                $translationModel->getAttribute('partner_id')
            ]);

            $this->syncAttachments($translationModel, $key, $attachmentsMap);
        }

        return true;
    }

    protected function syncAttachments(Model $model, string $key, SupportCollection $attachmentsMap): void
    {
        if ($attachmentsMap->has($key)) {
            $model->attachments()->sync($attachmentsMap->get($key));
        }
    }

    public function down(?array $data = null): bool
    {
        return true;
    }
}
