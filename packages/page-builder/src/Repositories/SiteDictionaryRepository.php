<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Repositories;

use DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Tech\History\Repositories\Contracts\FireHistoryContract;
use Tech\Page\Builder\Model\SiteDictionaries\SiteDictionary;
use Tech\Page\Builder\Model\SiteDictionaries\SiteDictionaryTranslation;
use Throwable;

final class SiteDictionaryRepository implements FireHistoryContract
{
    public const string ENTITY_NAME = 'site_dictionary';

    public function __construct(private SiteDictionary $model)
    {
    }

    /**
     * @return LengthAwarePaginator<SiteDictionary>
     */
    public function getPlatformPagination(): LengthAwarePaginator
    {
        return $this->model::query()->with(['translations'])->defaultSort('created_at', 'asc')->paginate();
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed>|null $translations
     *
     * @throws Throwable
     */
    public function saveFromPlatform(SiteDictionary $model, array $data, array $translations = null): SiteDictionary
    {
        return DB::transaction(static function () use ($model, $data, $translations) {
            $model->fill($data)->save();
            if ($translations === null) {
                return $model;
            }

            $model->load('translations');
            /** @var Collection<string, SiteDictionaryTranslation> $collectTranslations */
            $collectTranslations = $model->translations;
            $collectTranslations = $collectTranslations->keyBy('locale');
            foreach ($translations as $lang => $translation) {
                if ($collectTranslations->has($lang)) {
                    /** @var SiteDictionaryTranslation $siteDictionaryTranslation */
                    $siteDictionaryTranslation = $collectTranslations->get($lang);
                    $siteDictionaryTranslation->update([
                        'text' => $translation['text'],
                    ]);
                    continue;
                }

                $model->translations()->create([
                    'text' => $translation['text'],
                    'locale' => $lang,
                ]);
            }
            return $model;
        }, 2);
    }

    public function getModel(): SiteDictionary
    {
        return $this->model;
    }

    public function delete(string|Model $item): mixed
    {
        if ($item instanceof Model) {
            return $item->delete();
        }

        return $this->model::whereId($item)->delete();
    }

    public function getEntityName(): string
    {
        return self::ENTITY_NAME;
    }

    public function findRecordById(string $id): ?array
    {
        return $this->model::query()
            ->select(['id', 'code'])
            ->with(['translations'])
            ->where('id', $id)
            ->first()
            ?->toArray();
    }

    public function getByCodes(array $codes): Collection
    {
        return $this->model::query()->with(['translation_or_default'])->select(['id' ,'code'])->whereIn('code', $codes)->get();
    }
}
