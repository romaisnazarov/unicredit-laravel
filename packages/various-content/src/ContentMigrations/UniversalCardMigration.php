<?php

declare(strict_types=1);

namespace Tech\Various\Content\ContentMigrations;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Tech\Migrator\Services\AbstractMigrate;
use Tech\Migrator\Services\Attachment;
use Tech\Various\Content\Models\UniversalCards\UniversalCard;
use Tech\Various\Content\Models\UniversalCards\UniversalCardTranslation;

class UniversalCardMigration extends AbstractMigrate
{
    public function __construct(
        protected UniversalCard $model,
        protected UniversalCardTranslation $modelTranslation
    ) {
    }

    public static function slug(): string
    {
        return 'universal-card';
    }

    public function createData(?array $params = null): array
    {
        $items = $this->model::query()
            ->select(['id', 'active', 'sort', 'icon', 'universal_card_section_category_id'])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('id', $params['params']))
            ->get();

        $translations = $this->modelTranslation::query()
            ->with(['attachments'])
            ->select(['id', 'title', 'description', 'description_list', 'buttons', 'universal_card_id', 'locale', 'post_description'])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('universal_card_id', $params['params']))
            ->get();

        $attachments = $translations->map(
            static fn (UniversalCardTranslation $translation) => $translation->getAttribute('attachments')->map(
                static fn ($attachment) => new Attachment(
                    sprintf(
                        '%s%s.%s',
                        $attachment->getAttribute('path'),
                        $attachment->getAttribute('name'),
                        $attachment->getAttribute('extension')
                    ),
                    implode('|', [
                        'translation',
                        $translation->getAttribute('locale'),
                        $translation->getAttribute('universal_card_id')
                    ]),
                    $attachment->getAttribute('original_name'),
                    $attachment->getAttribute('group')
                )
            )
        );

        $attachments->flatten(1)->map(fn ($attachment) => $this->setAttachment($attachment));

        return  [
            'items' => $items->toArray(),
            'translations' => $translations->map->unsetRelations()->except('id')->toArray(),
        ];
    }

    public function up(?array $data = null): bool
    {
        $items = collect($data['items']);

        $itemsId = $items->pluck('id')->toArray();
        $itemsIdDb = $this->model->query()->select(['id'])->whereIn('id', $itemsId)->get()->pluck('id')->toArray();

        $itemsCreate = $items->whereNotIn('id', $itemsIdDb);
        $itemsUpdate = $items->whereIn('id', $itemsIdDb);

        $this->model::insert($itemsCreate->toArray());

        foreach ($itemsUpdate->toArray() as $item) {
            $this->model::query()->where('id', $item['id'])->update($item);
        }

        if (!array_key_exists('translations', $data)) {
            return true;
        }

        $attachments = $this->saveAttachments($data['attachments'] ?? []);
        $attachmentsMap = empty($attachments) ? [] : collect($attachments)->groupBy('key')->map->pluck('id');

        $translations = collect($data['translations'] ?? []);
        $translations->each(function (array $item) use ($attachmentsMap): void {
            $locale = $item['locale'];
            $universalCardId = $item['universal_card_id'];
            unset($item['locale'], $item['universal_card_id']);
            $sectionTranslation = $this->modelTranslation::updateOrCreate([
                'locale' => $locale,
                'universal_card_id' => $universalCardId,
            ], $item);

            if (!empty($attachmentsMap)) {
                //готовим ключ, по которому мы найдем ве id файлов
                $key = implode('|', [
                    'translation',
                    $sectionTranslation->getAttribute('locale'),
                    $sectionTranslation->getAttribute('universal_card_id')
                ]);

                //метод синкает файлы
                $this->syncAttachments($sectionTranslation, $key, $attachmentsMap);
            }
        });

        return true;
    }

    private function syncAttachments(Model $model, string $key, Collection $attachmentsMap): void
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
