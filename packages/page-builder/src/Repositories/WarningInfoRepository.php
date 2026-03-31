<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Repositories;

use DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Tech\History\Repositories\Contracts\FireHistoryContract;
use Tech\MainKernel\Filters\AbstractFilter;
use Tech\Page\Builder\Model\WarningInfo\WarningInfo;
use Tech\Page\Builder\Model\WarningInfo\WarningInfoTranslation;
use Throwable;

final class WarningInfoRepository implements FireHistoryContract
{
    public const string ENTITY_NAME = 'warning_info';

    public function __construct(private WarningInfo $model)
    {
    }

    public function getByFilter(AbstractFilter $filter, ?array $showedInfos = []): Collection
    {
        $query = $this->model::query()
            ->with(['translation_or_default'])
            ->select(['id'])
            ->entityFilter($filter);

        if (!empty($showedInfos)) {
            $query->whereNotIn('id', $showedInfos);
        }

        return $query->get();
    }

    /**
     * @return LengthAwarePaginator<WarningInfo>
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
    public function saveFromPlatform(WarningInfo $model, array $data, array $translations = null): WarningInfo
    {
        return DB::transaction(static function () use ($model, $data, $translations) {
            $model->fill($data)->save();
            if ($translations === null) {
                return $model;
            }

            $model->load('translations');
            /** @var Collection<string, WarningInfoTranslation> $collectTranslations */
            $collectTranslations = $model->translations;
            $collectTranslations = $collectTranslations->keyBy('locale');
            foreach ($translations as $lang => $translation) {
                if ($collectTranslations->has($lang)) {
                    /** @var WarningInfoTranslation $siteDictionaryTranslation */
                    $siteDictionaryTranslation = $collectTranslations->get($lang);
                    $siteDictionaryTranslation->update($translation);
                    continue;
                }

                $model->translations()->create([
                    'locale' => $lang,
                    ...$translation
                ]);
            }
            return $model;
        }, 2);
    }

    public function getModel(): WarningInfo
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
            ->select(['id', 'active', 'locales', 'site_section_types'])
            ->with(['translations'])
            ->where('id', $id)
            ->first()
            ?->toArray();
    }
}
