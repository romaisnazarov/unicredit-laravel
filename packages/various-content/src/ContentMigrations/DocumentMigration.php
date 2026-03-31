<?php

declare(strict_types=1);

namespace Tech\Various\Content\ContentMigrations;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Tech\Migrator\Services\AbstractMigrate;
use Tech\Migrator\Services\Attachment;
use Tech\Various\Content\Models\Documents\Document;
use Tech\Various\Content\Models\Documents\DocumentTranslation;

final class DocumentMigration extends AbstractMigrate
{
    public function __construct(
        protected Document            $item,
        protected DocumentTranslation $itemTranslation
    ) {
    }

    public static function slug(): string
    {
        return 'document';
    }

    public function createData(?array $params = null): array
    {
        $items = $this->item::query()
            ->select(['id', 'active', 'hide_from_search', 'legacy_url'])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('id', $params['params']))
            ->get();

        $translations = $this->itemTranslation::query()
            ->with(['attachments'])
            ->select(['id', 'title', 'document_id', 'admin_title', 'locale'])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('document_id', $params['params']))
            ->get();


        //тут изначально мы собираем все файлы модели Attachment
        $attachments = $translations->map(
            static fn (DocumentTranslation $translation) => $translation->getAttribute('attachments')->map(static fn ($attachment) => new Attachment(
                //путь можно не трогать, оставить как есть
                sprintf(
                    '%s%s.%s',
                    $attachment->getAttribute('path'),
                    $attachment->getAttribute('name'),
                    $attachment->getAttribute('extension')
                ),
                //это ключ, по которому можно найти нужный элементы при исполнении миграции
                implode('|', [
                    'translation',
                    $translation->getAttribute('locale'),
                    $translation->getAttribute('document_id')
                ]),
                $attachment->getAttribute('original_name'),
                $attachment->getAttribute('group')
            ))
        );

        //все что мы получили, необходимо запихнуть в метож setAttachment
        $attachments->flatten(1)->map(fn ($attachment) => $this->setAttachment($attachment));

        return [
            'items' => $items->toArray(),
            'translations' => $translations->map->only(['title', 'document_id', 'locale'])->toArray()
        ];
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

        $itemsCreateTranslations = $translations->whereNotIn('document_id', $itemsIdDb);
        $itemsUpdateTranslations = $translations->whereIn('document_id', $itemsIdDb);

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
                $translationModel->getAttribute('document_id')
            ]);

            //метод синкает файлы
            $this->syncAttachments($translationModel, $key, $attachmentsMap);
        }

        foreach ($itemsUpdateTranslations->toArray() as $item) {
            $translationModel = $this->itemTranslation::query()
                ->where('locale', $item['locale'])
                ->where('document_id', $item['document_id'])
                ->first();
            if (!$translationModel) {
                continue;
            }

            $translationModel->update($item);

            $key = implode('|', [
                'translation',
                $translationModel->getAttribute('locale'),
                $translationModel->getAttribute('document_id')
            ]);

            $this->syncAttachments($translationModel, $key, $attachmentsMap);
        }

        return true;
    }

    protected function syncAttachments(Model $model, string $key, Collection $attachmentsMap): void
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
