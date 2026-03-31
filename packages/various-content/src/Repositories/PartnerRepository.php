<?php

declare(strict_types=1);

namespace Tech\Various\Content\Repositories;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection as SupportCollection;
use Tech\History\Repositories\Contracts\FireHistoryContract;
use Tech\Various\Content\Models\News\News;
use Tech\Various\Content\Models\News\NewsTranslation;
use Tech\Various\Content\Models\Partner\Partner;
use Tech\Various\Content\Models\Partner\PartnerTranslation;
use Tech\Various\Content\Platform\Filters\SectionFilter;
use Tech\Various\Content\Services\Platform\ModelSaver;
use Throwable;

final readonly class PartnerRepository implements FireHistoryContract
{
    public function __construct(
        private Partner $model,
        private ModelSaver $modelSaver,
    ) {
    }

    /**
     * @return LengthAwarePaginator<Partner>
     */
    public function platformPaginate(): LengthAwarePaginator
    {
        return $this->model::filtersApply([SectionFilter::class])
            ->with(['translation_or_default'])
            ->defaultSort('created_at', 'desc')
            ->paginate();
    }

    /**
     * @param SupportCollection<string, mixed> $data
     *
     * @throws Throwable
     */
    public function saveFromPlatform(Partner $model, SupportCollection $data): Partner
    {
        $dataForSave = $this->modelSaver->prepareData($data, ['sections'], ['attachments']);
        $syncClosure = $this->modelSaver->makeSyncClosure();
        return $this->modelSaver->saveFromPlatform($model, $dataForSave, $syncClosure);
    }

    public function delete(string|Partner $item): mixed
    {
        if ($item instanceof Partner) {
            return $item->delete();
        }

        return $this->model::whereId($item)->delete();
    }

    public function getEntityName(): string
    {
        return $this->model->getTable();
    }

    public function findRecordById(string $id): ?array
    {
        return $this->model::query()
            ->select(['id', 'sort', 'active'])
            ->with([
                'translation' => static fn (HasOne|Relation|PartnerTranslation $query) => $query->select([
                    'id', 'title', 'partner_id', 'locale'
                ]),
                'sections' => static fn (HasOne|Relation|PartnerTranslation $query) => $query->select(['id']),
            ])
            ->where('id', $id)
            ->first()
            ?->toArray();
    }

    /**
     * @return Collection<int, News>
     */
    public function getActual(?int $limit = null, ?string $sectionId = null, ?string $relation = 'sections'): Collection
    {
        return $this->model::query()
            ->where('active', true)
            ->withWhereHas(
                'translation_or_default',
                static fn (HasOne|NewsTranslation|Relation|Builder $q) => $q->withWhereHas('attachments')
            )
            ->when(
                $sectionId !== null,
                static fn (HasOne|NewsTranslation|Relation|Builder $q) => $q
                    ->withWhereHas($relation, static fn ($q) => $q->where('id', $sectionId))
            )
            ->when($limit !== null, static fn (Builder $q) => $q->limit((int) $limit))
            ->orderBy('sort')
            ->get();
    }
}
