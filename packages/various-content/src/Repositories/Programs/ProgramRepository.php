<?php

declare(strict_types=1);

namespace Tech\Various\Content\Repositories\Programs;

use DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\LengthAwarePaginator;
use Tech\History\Repositories\Contracts\FireHistoryContract;
use Tech\Various\Content\Models\Programs\Program;
use Tech\Various\Content\Models\Programs\ProgramTranslation;
use Tech\Various\Content\Platform\Filters\ProgramFilter;
use Throwable;

final class ProgramRepository implements FireHistoryContract
{
    public const string ENTITY_NAME = 'program';

    public function __construct(
        private readonly Program $model
    ) {
    }

    public function getAll(): Collection
    {
        return $this->model::query()
            ->with(['translation_or_default'])
            ->get();
    }

    public function getById(array $id): Collection
    {
        return $this->model::query()->with([
            'tod' => static fn ($query) => $query->with(['attachments'])
        ])
            ->select([
                'id'
            ])
            ->whereIn('id', $id)
            ->where('active', true)
            ->get();
    }

    public function findForPlatformEdit(string|Program $item): ?Program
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
        return $this->model::filtersApply([ProgramFilter::class])
            ->filters()
            ->with(['translation_or_default','translation_or_default.attachments', 'category.translation_or_default'])
            ->defaultSort('created_at', 'desc')
            ->paginate();
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed>|null $translation
     *
     * @throws Throwable
     */
    public function saveFromPlatform(Program $model, array $data, ?array $translation = null): Program
    {
        return DB::transaction(static function () use ($model, $data, $translation) {
            $model->fill($data)->save();
            if ($translation === null) {
                return $model;
            }

            $model->load('translation');

            $attachments = $translation['attachments'] ?? [];
            unset($translation['attachments'], $translation['categories']);

            $translationModel = $model->translation;
            if ($translationModel !== null) {
                $translationModel->fill($translation)->save();
            } else {
                $translationModel = $model->translation()->create($translation);
            }

            if (!empty($attachments)) {
                $translationModel->attachments()->sync($attachments);
            }

            return $model;
        }, 2);
    }

    public function delete(string|Program $item): mixed
    {
        if ($item instanceof Program) {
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
                'category',
                'category.translation_or_default',
                'translation' => static fn (HasOne|Relation|ProgramTranslation $query) => $query->select([
                    'id', 'title', 'short_description', 'description', 'program_id', 'locale', 'buttons', 'content', 'settings'
                ]),
            ])
            ->where('id', $id)
            ->first()
            ?->toArray();
    }

    public function findRecordsByCategoriesIds(array $list, ?int $limit = null): Collection
    {
        return $this->model::query()
            ->select(['id', 'sort', 'active'])
            ->with('category')
            ->where('active', true)
            ->when(count($list), static function ($query) use ($list): void {
                $query->wherein('program_category_id', $list);
            })
            ->withWhereHas(
                'tod',
                static fn (HasOne|ProgramTranslation|Relation|Builder $q) => $q->with('attachments')
            )
            ->when($limit !== null, static fn (Builder $q) => $q->limit((int)$limit))
            ->orderBy('sort')
            ->get();
    }
}
