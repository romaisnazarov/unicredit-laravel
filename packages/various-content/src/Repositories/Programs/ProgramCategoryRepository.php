<?php

declare(strict_types=1);

namespace Tech\Various\Content\Repositories\Programs;

use DB;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\LengthAwarePaginator;
use Tech\History\Repositories\Contracts\FireHistoryContract;
use Tech\Various\Content\Models\News\NewsTagTranslation;
use Tech\Various\Content\Models\Programs\ProgramCategories;
use Throwable;

final class ProgramCategoryRepository implements FireHistoryContract
{
    public const string ENTITY_NAME = 'program_category';

    public function __construct(
        private ProgramCategories $model
    ) {
    }

    public function findForPlatformEdit(string|ProgramCategories $item): ?ProgramCategories
    {
        if (is_string($item)) {
            $item = $this->model::query()->where('id', $item)->first();
        }

        if ($item === null) {
            return null;
        }

        return $item->load(['translation']);
    }

    public function platformPaginate(): LengthAwarePaginator
    {
        return $this->model::query()
            ->with(['translation_or_default'])
            ->defaultSort('created_at', 'desc')
            ->paginate();
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed>|null $translation
     *
     * @throws Throwable
     */
    public function saveFromPlatform(ProgramCategories $model, array $data, array $translation = null): ProgramCategories
    {
        return DB::transaction(static function () use ($model, $data, $translation) {
            $model->fill($data)->save();
            if ($translation === null) {
                return $model;
            }

            $model->load('translation');

            $translationModel = $model->translation;
            if ($translationModel !== null) {
                $model->translation()->update($translation);
            } else {
                $model->translation()->create($translation);
            }

            return $model;
        }, 2);
    }

    public function delete(string|ProgramCategories $item): mixed
    {
        if ($item instanceof ProgramCategories) {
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
            ->select(['id', 'sort', 'active'])
            ->with([
                'translation' => static fn (HasOne|Relation|NewsTagTranslation $query) => $query->select([
                    'id', 'title', 'program_categories_id', 'locale'
                ]),
            ])
            ->where('id', $id)
            ->first()
            ?->toArray();
    }
}
