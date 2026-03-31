<?php

declare(strict_types=1);

namespace Tech\Various\Content\Repositories\Benefits;

use DB;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Tech\History\Repositories\Contracts\FireHistoryContract;
use Tech\Various\Content\Models\Benefits\Benefit;
use Tech\Various\Content\Models\Benefits\BenefitTranslation;
use Tech\Various\Content\Platform\Filters\BenefitFilter;
use Throwable;

class BenefitRepository implements FireHistoryContract
{
    public const string ENTITY_NAME = 'benefit';

    public function __construct(
        protected Benefit $model
    ) {
    }

    public function getAll(): Collection
    {
        return $this->model::query()
            ->with(['tod'])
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

    public function findForPlatformEdit(string|Benefit $item): ?Benefit
    {
        if (is_string($item)) {
            $item = $this->model::query()->where('id', $item)->first();
        }

        if ($item === null) {
            return null;
        }

        return $item->load([
            'translation' => static fn (HasOne|Relation $query) => $query->with('attachments')
        ]);
    }

    /**
     * @return LengthAwarePaginator<Benefit>
     */
    public function platformPaginate(): LengthAwarePaginator
    {
        return $this->model::filtersApply([BenefitFilter::class])
            ->with(['tod'])
            ->defaultSort('created_at', 'desc')
            ->paginate();
    }

    /**
     * @param array<string, mixed> $data
     *
     * @throws Throwable
     */
    public function saveFromPlatform(Benefit $model, array $data, array $translations = null): Benefit
    {
        return DB::transaction(static function () use ($model, $data, $translations) {
            $model->fill($data)->save();
            if ($translations === null) {
                return $model;
            }

            $model->load('translations');
            /** @var Collection<string, BenefitTranslation> $collectTranslations */
            $collectTranslations = $model->translations;
            $collectTranslations = $collectTranslations->keyBy('locale');
            foreach ($translations as $lang => $translation) {
                $attachments = $translation['attachments'] ?? [];
                unset($translation['attachments']);
                if ($collectTranslations->has($lang)) {
                    /** @var BenefitTranslation $translationModel */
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

    public function delete(string|Benefit $item): mixed
    {
        if ($item instanceof Benefit) {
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
            ->select(['id', 'active'])
            ->with([
                'translation' => static fn (HasOne|Relation $query) => $query->select([
                    'id', 'title', 'description', 'benefits', 'benefit_id', 'locale'
                ]),
            ])
            ->where('id', $id)
            ->first()
            ?->toArray();
    }
}
