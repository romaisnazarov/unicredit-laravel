<?php

declare(strict_types=1);

namespace Tech\Various\Content\ContentMigrations;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Tech\Migrator\Services\AbstractMigrate;
use Tech\Migrator\Services\Attachment;
use Tech\Various\Content\Models\Offers\Offer;
use Tech\Various\Content\Models\Offers\OfferTranslation;

final class OfferMigration extends AbstractMigrate
{
    public function __construct(
        protected Offer $offer,
        protected OfferTranslation $offerTranslation
    ) {
    }

    public static function slug(): string
    {
        return 'offer';
    }

    public function createData(?array $params = null): array
    {
        $items = $this->offer::query()
            ->select(['id', 'active', 'sort', 'type', 'offer_category_id'])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('id', $params['params']))
            ->get();

        $translations = $this->offerTranslation::query()
            ->with(['attachments'])
            ->select(['id', 'title', 'description', 'buttons', 'offer_id', 'locale'])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('offer_id', $params['params']))
            ->get();


        //тут изначально мы собираем все файлы модели Attachment
        $attachments = $translations->map(static fn (OfferTranslation $translation) => $translation->getAttribute('attachments')->map(static fn ($attachment) => new Attachment(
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
                $translation->getAttribute('offer_id')
            ]),
            $attachment->getAttribute('original_name'),
            $attachment->getAttribute('group')
        )));

        //все что мы получили, необходимо запихнуть в метож setAttachment
        $attachments->flatten(1)->map(fn ($attachment) => $this->setAttachment($attachment));

        return [
            'items' => $items->toArray(),
            'translations' => $translations->map->only(['title', 'description', 'buttons', 'offer_id', 'locale'])->toArray()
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
        $itemsIdDb = $this->offer->query()->select(['id'])->whereIn('id', $itemsId)->get()->pluck('id')->toArray();

        $itemsCreate = $items->whereNotIn('id', $itemsIdDb);
        $itemsUpdate = $items->whereIn('id', $itemsIdDb);

        $itemsCreateTranslations = $translations->whereNotIn('offer_id', $itemsIdDb);
        $itemsUpdateTranslations = $translations->whereIn('offer_id', $itemsIdDb);

        $this->offer::insert($itemsCreate->toArray());

        foreach ($itemsUpdate->toArray() as $item) {
            $this->offer::query()->where('id', $item['id'])->update($item);
        }

        foreach ($itemsCreateTranslations->toArray() as $item) {
            $translationModel = $this->offerTranslation::create($item);

            //готовим ключ, по которому мы найдем ве id файлов
            $key = implode('|', [
                'translation',
                $translationModel->getAttribute('locale'),
                $translationModel->getAttribute('offer_id')
            ]);

            //метод синкает файлы
            $this->syncAttachments($translationModel, $key, $attachmentsMap);
        }

        foreach ($itemsUpdateTranslations->toArray() as $item) {
            $translationModel = $this->offerTranslation::query()
                ->where('locale', $item['locale'])
                ->where('offer_id', $item['offer_id'])
                ->first();
            if (!$translationModel) {
                continue;
            }

            $translationModel->update($item);

            $key = implode('|', [
                'translation',
                $translationModel->getAttribute('locale'),
                $translationModel->getAttribute('offer_id')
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
