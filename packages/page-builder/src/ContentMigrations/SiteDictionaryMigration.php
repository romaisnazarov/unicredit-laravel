<?php

declare(strict_types=1);

namespace Tech\Page\Builder\ContentMigrations;

use Tech\Migrator\Services\AbstractMigrate;
use Tech\Page\Builder\Model\SiteDictionaries\SiteDictionary;
use Tech\Page\Builder\Model\SiteDictionaries\SiteDictionaryTranslation;

final class SiteDictionaryMigration extends AbstractMigrate
{
    public function __construct(
        protected SiteDictionary $siteDictionary,
        protected SiteDictionaryTranslation $siteDictionaryTranslation
    ) {
    }

    public static function slug(): string
    {
        return 'site-dictionary';
    }

    public function createData(?array $params = null): array
    {
        $items = $this->siteDictionary::query()
            ->select(['id', 'code'])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('id', $params['params']))
            ->get();

        $translations = $this->siteDictionaryTranslation->query()
            ->select(['text', 'locale', 'site_dictionary_id'])
            ->when(!empty($params['params']), static fn ($q) => $q->whereIn('site_dictionary_id', $params['params']))
            ->get();
        return [
            'items' => $items->toArray(),
            'languages' => $translations->toArray(),
        ];
    }

    public function up(?array $data = null): bool
    {
        $items = collect($data['items']);
        $languages = collect($data['languages']);

        $itemsId = $items->pluck('id')->toArray();
        $itemsIdDb = $this->siteDictionary->query()->select(['id'])->whereIn('id', $itemsId)->get()->pluck('id')->toArray();
        $itemsCreate = $items->whereNotIn('id', $itemsIdDb);
        $itemsCreateLanguages = $languages->whereNotIn('site_dictionary_id', $itemsIdDb);
        $this->siteDictionary::insert($itemsCreate->toArray());
        $this->siteDictionaryTranslation::insert($itemsCreateLanguages->toArray());
        $itemsUpdate = $items->whereIn('id', $itemsIdDb);
        $itemsUpdateLanguages = $languages->whereIn('site_dictionary_id', $itemsIdDb);
        $itemsUpdate->each(static function (array $item): void {
            SiteDictionary::updateOrCreate(
                [
                    'id' => $item['id']
                ],
                [
                    'code' => $item['code'],
                ]
            );
        });
        $itemsUpdateLanguages->each(static function (array $language): void {
            SiteDictionaryTranslation::updateOrCreate(
                [
                    'site_dictionary_id' => $language['site_dictionary_id'],
                    'locale' => $language['locale'],
                ],
                [
                    'text' => $language['text'],
                ]
            );
        });

        return true;
    }

    public function down(?array $data = null): bool
    {
        return true;
    }
}
