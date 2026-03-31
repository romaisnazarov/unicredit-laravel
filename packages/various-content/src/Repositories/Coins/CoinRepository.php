<?php

declare(strict_types=1);

namespace Tech\Various\Content\Repositories\Coins;

use DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\LengthAwarePaginator;
use Tech\History\Repositories\Contracts\FireHistoryContract;
use Tech\Various\Content\Models\Coins\Coin;
use Tech\Various\Content\Models\Coins\CoinTranslation;
use Throwable;

class CoinRepository implements FireHistoryContract
{
    public const string ENTITY_NAME = 'coin';

    public function __construct(
        protected Coin $model
    ) {
    }

    public function get(): Collection
    {
        return $this->model::query()->with([
            'tod' => static fn ($query) => $query->with(['attachments'])
        ])
            ->select([
                'id'
            ])
            ->where('active', true)
            ->orderBy('sort')
            ->get();
    }

    public function findForPlatformEdit(string|Coin $item): ?Coin
    {
        if (is_string($item)) {
            $item = $this->model::query()->where('id', $item)->first();
        }

        return $item?->load([
            'translation' => static fn (HasOne|Relation $query) => $query->with('attachments')
        ]);
    }

    /**
     * @return LengthAwarePaginator<Coin>
     */
    public function platformPaginate(): LengthAwarePaginator
    {
        return $this->model::query()
            ->select(['id', 'sort', 'active'])
            ->with(['translation_or_default'])
            ->defaultSort('created_at', 'desc')
            ->paginate();
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, array> $translations
     *
     * @throws Throwable
     */
    public function saveFromPlatform(Coin $model, array $data, ?array $translations = null): Coin
    {
        return DB::transaction(static function () use ($model, $data, $translations) {
            $model->fill($data)->save();

            if ($translations === null) {
                return $model;
            }

            $model->load('translations');
            /** @var Collection<string, CoinTranslation> $collectTranslations */
            $collectTranslations = $model->translations;
            $collectTranslations = $collectTranslations->keyBy('locale');
            foreach ($translations as $lang => $translation) {
                $attachments = $translation['attachments'] ??= [];
                unset($translation['attachments']);
                if ($collectTranslations->has($lang)) {
                    /** @var CoinTranslation $translationModel */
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

    public function delete(string|Coin $item): mixed
    {
        if ($item instanceof Coin) {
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
            ->select(['id', 'active', 'sort'])
            ->with([
                'translation' => static fn (HasOne|Relation $query) => $query->select([
                    'id', 'title', 'content', 'coin_id', 'locale'
                ]),
            ])
            ->where('id', $id)
            ->first()
            ?->toArray();
    }

    public function findModal(string $id): ?Coin
    {
        return $this->model::query()
            ->with([
                'tod' => static fn (Relation $relation) => $relation->with('attachments'),
            ])
            ->select(['id'])
            ->where('id', $id)
            ->where('active', true)
            ->first();
    }
}
