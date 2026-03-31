<?php

declare(strict_types=1);

namespace Tech\Various\Content\Repositories\Faq;

use DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\LengthAwarePaginator;
use Tech\History\Repositories\Contracts\FireHistoryContract;
use Tech\MainKernel\Filters\AbstractFilter;
use Tech\Various\Content\Models\Faq\Faq;
use Tech\Various\Content\Models\Faq\FaqTranslation;
use Throwable;

class FaqRepository implements FireHistoryContract
{
    public const string ENTITY_NAME = 'faq';

    public function __construct(
        protected Faq $model
    ) {
    }

    public function getByFilter(AbstractFilter $filter): Collection
    {
        return $this->model::query()
            ->with(['tod'])
            ->select(['id', 'active', 'sort', 'faq_group_id'])
            ->entityFilter($filter)
            ->orderBy('sort')
            ->get();
    }

    public function platformPaginate(): LengthAwarePaginator
    {
        return $this->model::query()->with(['translations'])->defaultSort('created_at', 'asc')->paginate();
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $translations
     *
     * @throws Throwable
     */
    public function saveFromPlatform(Faq $model, array $data, array $translations = []): Faq
    {
        return DB::transaction(static function () use ($model, $data, $translations) {
            $model->fill($data)->save();
            if (empty($translations)) {
                return $model;
            }

            $model->load('translations');
            /** @var Collection<string, FaqTranslation> $collectTranslations */
            $collectTranslations = $model->translations;
            $collectTranslations = $collectTranslations->keyBy('locale');
            foreach ($translations as $lang => $translation) {
                $attachments = $translation['attachments'] ?? [];
                unset($translation['attachments']);
                if ($collectTranslations->has($lang)) {
                    /** @var FaqTranslation $translationModel */
                    $translationModel = $collectTranslations->get($lang);
                    $translationModel->update($translation);
                } else {
                    $translationModel = $model->translations()->create([
                        'locale' => $lang,
                        ...$translation
                    ]);
                }

                $translationModel->attachments()->sync($attachments);
            }
            return $model;
        }, 2);
    }

    public function delete(string|Model $item): mixed
    {
        if ($item instanceof Model) {
            return $item->delete();
        }

        return $this->model::query()->whereId($item)->delete();
    }

    public function getEntityName(): string
    {
        return self::ENTITY_NAME;
    }

    public function findRecordById(string $id): ?array
    {
        return $this->model::query()
            ->select(['id', 'active', 'sort', 'faq_group_id'])
            ->with([
                'translation' => static fn (HasOne|Relation $query) => $query->select([
                    'id', 'title', 'content', 'faq_id', 'locale'
                ]),
            ])
            ->where('id', $id)
            ->first()
            ?->toArray();
    }

    public function getByGroupId(array $id): Collection
    {
        return $this->model::query()->with([
            'tod' => static fn ($query) => $query->with(['attachments']),
            'documents' => static fn ($query) => $query->with(['tod.attachments'])
        ])
            ->select([
                'id'
            ])
            ->whereIn('faq_group_id', $id)
            ->where('active', true)
            ->orderBy('sort')
            ->get();
    }
}
