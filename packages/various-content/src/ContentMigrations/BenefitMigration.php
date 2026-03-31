<?php

declare(strict_types=1);

namespace Tech\Various\Content\ContentMigrations;

use Illuminate\Support\Collection;
use Tech\Migrator\Services\AbstractMigrate;
use Tech\Migrator\Services\Attachment;
use Tech\Various\Content\Models\Benefits\Benefit;
use Tech\Various\Content\Models\Benefits\BenefitTranslation;

final class BenefitMigration extends AbstractMigrate
{
    public function __construct(
        protected Benefit            $model,
        protected BenefitTranslation $modelTranslation
    ) {
    }

    public function version(): string
    {
        return '0.0.1';
    }

    public static function slug(): string
    {
        return 'benefit';
    }

    public function createData(?array $params = null): array
    {
        $items = $this->model::query()
            ->select([
                'id',
                'active'
            ])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('id', $params['params']))
            ->get();

        $translations = $this->modelTranslation->query()
            ->with(['attachments'])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('benefit_id', $params['params']))
            ->get();

        $attachments = $translations->map(static fn (BenefitTranslation $translation) => $translation->getAttribute('attachments')->map(static fn ($attachment) => new Attachment(
            sprintf(
                '%s%s.%s',
                $attachment->getAttribute('path'),
                $attachment->getAttribute('name'),
                $attachment->getAttribute('extension')
            ),
            implode('|', [
                'translation',
                $translation->getAttribute('locale'),
                $translation->getAttribute('benefit_id')
            ]),
            $attachment->getAttribute('original_name'),
            $attachment->getAttribute('group')
        )));

        $attachments->flatten(1)->map(fn ($attachment) => $this->setAttachment($attachment));

        return [
            'items' => $items->toArray(),
            'translations' => $translations->map->only([
                'title',
                'description',
                'link',
                'link_caption',
                'benefits',
                'benefit_id',
                'locale',
                'link_as_button',
                'description_has_wrap',
                'title_class',
                'benefits_template',
                'with_title',
                'benefits_after_text',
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
        $items = collect($data['items']);
        $translations = collect($data['translations']);

        //тут мы получили все файлы с готовыми id для sync
        $attachments = $this->saveAttachments($data['attachments'] ?? []);

        //сделали мапу чтобы удобно было вытащить id файлов
        $attachmentsMap = collect($attachments)->groupBy('key')->map->pluck('id');

        $itemsId = $items->pluck('id')->toArray();
        $itemsIdDb = $this->model->query()->select(['id'])->whereIn('id', $itemsId)->get()->pluck('id')->toArray();

        $itemsCreate = $items->whereNotIn('id', $itemsIdDb);
        $itemsUpdate = $items->whereIn('id', $itemsIdDb);

        $itemsCreateTranslations = $translations->whereNotIn('benefit_id', $itemsIdDb);
        $itemsUpdateTranslations = $translations->whereIn('benefit_id', $itemsIdDb);

        foreach ($itemsCreate->toArray() as $item) {
            $this->model::query()->create($item);
        }

        foreach ($itemsUpdate->toArray() as $item) {
            $this->model::query()->where('id', $item['id'])->update($item);
        }

        foreach ($itemsCreateTranslations->toArray() as $item) {
            unset($item['id'], $items['attachments']);
            $translationModel = $this->modelTranslation::create($item);
            //готовим ключ, по которому мы найдем ве id файлов
            $key = implode('|', [
                'translation',
                $translationModel->getAttribute('locale'),
                $translationModel->getAttribute('benefit_id')
            ]);

            //метод синкает файлы
            $this->syncAttachments($translationModel, $key, $attachmentsMap);
        }

        foreach ($itemsUpdateTranslations->toArray() as $item) {
            unset($item['id'], $items['attachments']);
            $translationModel = $this->modelTranslation::query()
                ->where('locale', $item['locale'])
                ->where('benefit_id', $item['benefit_id'])
                ->first();
            if (!$translationModel) {
                continue;
            }

            $translationModel->update($item);

            $key = implode('|', [
                'translation',
                $translationModel->getAttribute('locale'),
                $translationModel->getAttribute('benefit_id')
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
}
