<?php

declare(strict_types=1);

namespace Tech\Page\Builder\ContentMigrations;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Tech\Migrator\Services\AbstractMigrate;
use Tech\Migrator\Services\Attachment;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilderTranslation;

final class PageBuilderSectionMigration extends AbstractMigrate
{
    public function __construct(
        protected PageSectionBuilder $section,
        protected PageSectionBuilderTranslation $sectionTranslation
    ) {
    }

    public static function slug(): string
    {
        return 'page-section';
    }

    public function createData(?array $params = null): array
    {
        $items = $this->section::query()
            ->select([
                'id',
                'active',
                'sort',
                'page_builder_id',
                'type',
                'is_header',
                'search_index',
                'through',
                'template',
                'is_gradient'
            ])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('id', $params['params']))
            ->get();

        $translations = $this->sectionTranslation->query()
            ->with(['attachments'])
            ->select([
                'id',
                'title',
                'description',
                'settings',
                'data',
                'locale',
                'section_id'
            ])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('section_id', $params['params']))
            ->get();

        $attachments = $translations->map(
            static fn (PageSectionBuilderTranslation $translation) => $translation->getAttribute('attachments')->map(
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
                        $translation->getAttribute('section_id')
                    ]),
                    $attachment->getAttribute('original_name'),
                    $attachment->getAttribute('group')
                )
            )
        );

        $attachments->flatten(1)->map(fn ($attachment) => $this->setAttachment($attachment));

        return [
            'items' => $items->toArray(),
            'languages' => $translations->map->unsetRelations()->toArray(),
        ];
    }

    public function up(?array $data = null): bool
    {
        $items = collect($data['items']);

        $itemsId = $items->pluck('id')->toArray();
        $itemsIdDb = $this->section->query()
            ->select(['id'])
            ->whereIn('id', $itemsId)
            ->get()
            ->pluck('id')
            ->toArray();
        $itemModel = $this->section;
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

        if (!array_key_exists('languages', $data)) {
            return true;
        }

        $attachments = $this->saveAttachments($data['attachments'] ?? []);
        $attachmentsMap = empty($attachments) ? [] : collect($attachments)->groupBy('key')->map->pluck('id');

        $languages = collect($data['languages']);
        $languages->each(function (array $item) use ($attachmentsMap): void {
            $locale = $item['locale'];
            $sectionId = $item['section_id'];
            unset($item['locale'], $item['section_id']);
            $sectionTranslation = $this->sectionTranslation::updateOrCreate([
                'locale' => $locale,
                'section_id' => $sectionId,
            ], $item);

            if (!empty($attachmentsMap)) {
                //готовим ключ, по которому мы найдем ве id файлов
                $key = implode('|', [
                    'translation',
                    $sectionTranslation->getAttribute('locale'),
                    $sectionTranslation->getAttribute('section_id')
                ]);

                //метод синкает файлы
                $this->syncAttachments($sectionTranslation, $key, $attachmentsMap);
            }
        });

        return true;
    }

    public function down(?array $data = null): bool
    {
        return true;
    }

    private function syncAttachments(Model $model, string $key, Collection $attachmentsMap): void
    {
        if ($attachmentsMap->has($key)) {
            $model->attachments()->sync($attachmentsMap->get($key));
        }
    }
}
