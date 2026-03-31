<?php

declare(strict_types=1);

namespace Tech\Various\Content\ContentMigrations;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Tech\Migrator\Services\AbstractMigrate;
use Tech\Migrator\Services\Attachment;
use Tech\Various\Content\Models\Programs\Program;
use Tech\Various\Content\Models\Programs\ProgramTranslation;

final class ProgramsMigration extends AbstractMigrate
{
    public function __construct(
        private readonly Program $program,
        private readonly ProgramTranslation $programTranslation
    ) {
    }

    public function version(): string
    {
        return '0.0.1';
    }

    public static function slug(): string
    {
        return 'programs';
    }

    public function createData(?array $params = null): array
    {
        $items = $this->program::query()
            ->select([
                'id',
                'active',
                'sort',
                'program_category_id',
            ])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('id', $params['params']))
            ->get();

        $translations = $this->programTranslation->query()
            ->with(['attachments'])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('program_id', $params['params']))
            ->get();

        $attachments = $translations->map(static fn (ProgramTranslation $translation) => $translation->getAttribute('attachments')->map(static fn ($attachment) => new Attachment(
            sprintf(
                '%s%s.%s',
                $attachment->getAttribute('path'),
                $attachment->getAttribute('name'),
                $attachment->getAttribute('extension')
            ),
            implode('|', [
                'translation',
                $translation->getAttribute('locale'),
                $translation->getAttribute('program_id')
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
                'short_description',
                'description',
                'program_id',
                'locale',
                'buttons',
                'content',
                'settings',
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
        $itemsIdDb = $this->program->query()->select(['id'])->whereIn('id', $itemsId)->get()->pluck('id')->toArray();

        $itemsCreate = $items->whereNotIn('id', $itemsIdDb);
        $itemsUpdate = $items->whereIn('id', $itemsIdDb);

        $itemsCreateTranslations = $translations->whereNotIn('program_id', $itemsIdDb);
        $itemsUpdateTranslations = $translations->whereIn('program_id', $itemsIdDb);

        $this->program::insert($itemsCreate->toArray());

        foreach ($itemsUpdate->toArray() as $item) {
            $this->program::query()->where('id', $item['id'])->update($item);
        }

        foreach ($itemsCreateTranslations->toArray() as $item) {
            unset($item['id'], $items['attachments']);
            $translationModel = $this->programTranslation::create($item);
            //готовим ключ, по которому мы найдем ве id файлов
            $key = implode('|', [
                'translation',
                $translationModel->getAttribute('locale'),
                $translationModel->getAttribute('program_id')
            ]);

            //метод синкает файлы
            $this->syncAttachments($translationModel, $key, $attachmentsMap);
        }

        foreach ($itemsUpdateTranslations->toArray() as $item) {
            unset($item['id'], $items['attachments']);
            $translationModel = $this->programTranslation::query()
                ->where('locale', $item['locale'])
                ->where('program_id', $item['program_id'])
                ->first();
            if (!$translationModel) {
                continue;
            }

            $translationModel->update($item);

            $key = implode('|', [
                'translation',
                $translationModel->getAttribute('locale'),
                $translationModel->getAttribute('program_id')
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
}
