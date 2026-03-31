<?php

declare(strict_types=1);

namespace Tech\Various\Content\Repositories\Information;

use DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Tech\History\Repositories\Contracts\FireHistoryContract;
use Tech\MainKernel\Filters\AbstractFilter;
use Tech\Various\Content\Models\Information\InformationTab;
use Tech\Various\Content\Models\Information\InformationTabTranslation;
use Tech\Various\Content\Platform\Filters\InformationTabFilter;
use Throwable;

final class InformationTabRepository implements FireHistoryContract
{
    public const string ENTITY_NAME = 'information_tab';

    public function __construct(private InformationTab $model)
    {
    }

    public function getByFilter(AbstractFilter $filter): Collection
    {
        return $this->model::query()
            ->with(['translation_or_default'])
            ->select(['id'])
            ->entityFilter($filter)
            ->get();
    }

    /**
     * @return LengthAwarePaginator<InformationTab>
     */
    public function getPlatformPagination(): LengthAwarePaginator
    {
        return $this->model::filtersApply([InformationTabFilter::class])
            ->with(['translations'])
            ->defaultSort('created_at', 'asc')
            ->paginate();
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed>|null $translations
     *
     * @throws Throwable
     */
    public function saveFromPlatform(InformationTab $model, array $data, array $translations = null): InformationTab
    {
        return DB::transaction(static function () use ($model, $data, $translations) {
            $model->fill($data)->save();
            if ($translations === null) {
                return $model;
            }

            $model->load('translations');
            /** @var Collection<string, InformationTabTranslation> $collectTranslations */
            $collectTranslations = $model->translations;
            $collectTranslations = $collectTranslations->keyBy('locale');
            foreach ($translations as $lang => $translation) {
                if ($collectTranslations->has($lang)) {
                    /** @var InformationTabTranslation $modelTranslation */
                    $modelTranslation = $collectTranslations->get($lang);
                    $modelTranslation->update($translation);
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

    public function getModel(): InformationTab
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
            ->select(['id','template'])
            ->with(['translations'])
            ->where('id', $id)
            ->first()
            ?->toArray();
    }

    public function getAll(): Collection
    {
        return $this->model::query()->select(['id','template'])->with(['tod'])->get();
    }
}
