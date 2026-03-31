<?php

declare(strict_types=1);

namespace Tech\Various\Content\Repositories\Information;

use DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Pagination\LengthAwarePaginator;
use Tech\History\Repositories\Contracts\FireHistoryContract;
use Tech\MainKernel\Filters\AbstractFilter;
use Tech\Page\Builder\Model\PageBuilders\SectionSettings;
use Tech\Various\Content\Models\Information\InformationItem;
use Tech\Various\Content\Models\Information\InformationItemTranslation;
use Throwable;

final readonly class InformationItemRepository implements FireHistoryContract
{
    public const string ENTITY_NAME = 'information_item';

    public function __construct(private InformationItem $model)
    {
    }

    public function getByFilter(AbstractFilter $filter): Collection
    {
        return $this->model::query()
            ->with(['tod'])
            ->select(['id', 'active', 'type', 'sort', 'information_id', 'information_tab_id', 'template'])
            ->entityFilter($filter)
            ->orderBy('sort')
            ->get();
    }

    public function getByFilterForView(AbstractFilter $filter): Collection
    {
        return $this->model::query()
            ->with([
                'tod' => static fn (HasOne $q) => $q->withCasts(['settings' => SectionSettings::class]),
                'tod.attachment'
            ])
            ->select(['id', 'type', 'sort', 'information_id', 'information_tab_id', 'template'])
            ->entityFilter($filter)
            ->where('active', true)
            ->orderBy('sort')
            ->get();
    }

    /**
     * @return LengthAwarePaginator<InformationItem>
     */
    public function getPlatformPagination(): LengthAwarePaginator
    {
        return $this->model::query()->with(['translations'])->defaultSort('created_at', 'asc')->paginate();
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $translations
     *
     * @throws Throwable
     */
    public function saveFromPlatform(InformationItem $model, array $data, array $translations = []): InformationItem
    {
        return DB::transaction(static function () use ($model, $data, $translations) {
            $model->fill($data)->save();
            if (empty($translations)) {
                return $model;
            }

            $model->load('translations');
            /** @var Collection<string, InformationItemTranslation> $collectTranslations */
            $collectTranslations = $model->translations;
            $collectTranslations = $collectTranslations->keyBy('locale');
            foreach ($translations as $lang => $translation) {
                $attachments = $translation['attachments'] ?? [];
                unset($translation['attachments']);
                if ($collectTranslations->has($lang)) {
                    /** @var InformationItemTranslation $translationModel */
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

    public function getModel(): InformationItem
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
            ->select(['id'])
            ->with(['translations'])
            ->where('id', $id)
            ->first()
            ?->toArray();
    }

    public function getAll(): Collection
    {
        return $this->model::query()->select(['id'])->with(['tod'])->get();
    }
}
