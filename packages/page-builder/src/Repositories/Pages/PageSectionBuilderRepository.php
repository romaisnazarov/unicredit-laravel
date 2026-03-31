<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Repositories\Pages;

use Database\Seeders\InitPageSeeder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection as SupportCollection;
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilderTranslation;
use Tech\Page\Builder\Model\PageBuilders\SectionSettings;
use Tech\Page\Builder\Services\PageBuilderService;
use Tech\Various\Content\Services\Platform\ModelSaver;
use Throwable;
use Exception;

/**
 * @phpstan-import-type SeedDataWithTranslation from InitPageSeeder
 */
final readonly class PageSectionBuilderRepository
{
    public function __construct(
        private PageSectionBuilder $model,
        private ModelSaver $modelSaver,
    ) {
    }

    public function findById(string $id)
    {
        return $this->model->query()
            ->with([
                'page' => static function (BelongsTo $query): void {
                    $query->with(['translation_or_default'])->select(['id']);
                },
                'translation_or_default'
            ])
            ->select(['id', 'page_builder_id'])
            ->where('id', $id)->first();
    }

    /**
     * @param array<string, mixed> $data
     */
    public function create(array $data): PageSectionBuilder
    {
        return $this->model->query()->create($data);
    }

    public function getThroughSectionsBySiteSectionType(string $siteSectionTypeId, ?string $parentId = null, bool $withActive = true): Collection
    {
        $sectionParentPage = $this->model::query()
            ->where('page_builder_id', $parentId)
            ->when($withActive === true, static fn ($q) => $q->where('active', true))
            ->where('through', true);

        return $this->model::query()
            ->with(['translation_or_default' => static fn (HasOne $q) => $q->withCasts(['settings' => SectionSettings::class])])
            ->when($withActive === true, static fn ($q) => $q->where('active', true))
            ->where(
                static fn (Builder $q) => $q
                    ->whereHas(
                        'page',
                        static fn (Builder $q) => $q
                            ->whereNull('parent_id')
                            ->where('site_section_type_id', $siteSectionTypeId)
                    )
                    ->where('through', true),
            )
            ->union($sectionParentPage)
            ->defaultSort('sort')
            ->get();
    }

    /**
     * @return Collection<int, PageSectionBuilder>
     */
    public function getByPageId(string $pageId, bool $withActive = true): Collection
    {
        return $this->model::query()
            ->with(['translation_or_default' => static fn (HasOne $q) => $q->withCasts(['settings' => SectionSettings::class])])
            ->when($withActive === true, static fn ($q) => $q->where('active', true))
            ->where('page_builder_id', $pageId)
            ->defaultSort('sort')
            ->get();
    }

    /**
     * @param SupportCollection<string, mixed> $data
     *
     * @throws Throwable
     */
    public function savePlatform(PageSectionBuilder $model, SupportCollection $data): RedirectResponse|bool
    {
        $pageBuilder = $model->page;
        $dataForSave = $this->modelSaver->prepareData($data, translationRelations: ['attachments']);
        $syncClosure = $this->modelSaver->makeSyncClosure();
        if ($this->shouldCreateVersion($pageBuilder)) {
            $pageVersion = app(PageBuilderService::class)->makeVersion($pageBuilder->id, []);
            if (!$pageVersion) {
                return false;
            }

            $sectionVersion = $this->findSectionVersion($pageVersion, $model);
            $this->modelSaver->saveFromPlatform($sectionVersion, $dataForSave, $syncClosure);

            return redirect()->route('platform.systems.pages.sections.main', [
                'page' => $pageVersion->id,
                'section' => $sectionVersion->id,
            ]);
        } else {
            $this->modelSaver->saveFromPlatform($model, $dataForSave, $syncClosure);
        }

        return true;
    }

    /**
     * @param array<string, array{position: positive-int}> $data
     */
    public function saveMenuType(PageSectionBuilder $model, array $data): PageSectionBuilder
    {
        //todo: it is not possible to save one menu for several items
        $model->menu_types()->sync($data);
        return $model;
    }

    public function delete(string|Model $item): mixed
    {
        if ($item instanceof Model) {
            $item = $item->id;
        }

        $item = $this->model::whereId($item)->first();

        $pageBuilder = $item->page;
        if ($this->shouldCreateVersion($pageBuilder)) {
            $pageVersion = app(PageBuilderService::class)->makeVersion($pageBuilder->id, []);

            if (!$pageVersion) {
                return false;
            }

            $this->deleteSectionVersion($pageVersion, $item);

            return redirect()->route('platform.systems.pages.sections', [
                'page' => $pageVersion->id,
            ]);
        }

        return $item->delete();
    }

    /**
     * @param list<string> $pageIds
     * @return Collection<int, PageSectionBuilder>
     */
    public function getForSearchIndex(array $pageIds): Collection
    {
        return $this->model::query()
            ->select(['id', 'type', 'page_builder_id'])
            ->whereIn('page_builder_id', $pageIds)
            ->where('active', true)
            ->where('search_index', true)
            ->get();
    }

    /**
     * @phpstan-param SeedDataWithTranslation $data
     */
    public function insertWithLang(array $data): void
    {
        foreach ($data['items'] as $item) {
            /** @var Model $model */
            $model = new $this->model();
            $model = $model->mergeFillable(['id']);
            $model->fill($item)->save();
        }

        app(PageSectionBuilderTranslation::class)->insert($data['translations']);
    }

    public function getVersionedSection(PageSectionBuilder $originalSection): ?array
    {
        $pageBuilder = $originalSection->page;
        $shouldCreateVersion = $this->shouldCreateVersion($pageBuilder);

        if (!$shouldCreateVersion) {
            return null;
        }

        $pageVersion = app(PageBuilderService::class)->makeVersion($pageBuilder->id, []);
        if (!$pageVersion) {
            return null;
        }

        $sectionVersion = $this->findSectionVersion($pageVersion, $originalSection);
        if (!$sectionVersion) {
            return null;
        }

        return [
            'page' => $pageVersion,
            'section' => $sectionVersion,
        ];
    }

    public function updateSortOrder($items): void
    {
        if ($items->isEmpty()) {
            return;
        }

        $firstItem = $items->first();
        $firstSection = $this->model::find($firstItem['id']);

        if (!$firstSection) {
            return;
        }

        $pageBuilder = $firstSection->page;

        if ($this->shouldCreateVersion($pageBuilder)) {
            throw new Exception('Сортировка возможна только внутри версии страницы. Cоздайте версию страницы для изменения порядка секций.');
        }

        foreach ($items as $item) {
            $this->model::where('id', $item['id'])->update(['sort' => $item['sortOrder']]);
        }
    }

    private function shouldCreateVersion(PageBuilder $pageBuilder): bool
    {
        return !$pageBuilder->is_draft_version
            && !app()->environment('local', 'development')
            && !$pageBuilder->copy_id;
    }

    private function findSectionVersion(PageBuilder $pageVersion, PageSectionBuilder $originalSection): ?PageSectionBuilder
    {
        $query = $pageVersion->sections()
            ->where('sort', $originalSection->sort);

        $sectionTitle = $originalSection->loadMissing('tod')->tod?->title;

        if ($sectionTitle) {
            $query->whereHas('tod', static function (Builder $q) use ($sectionTitle): void {
                $q->where('title', $sectionTitle);
            });
        } else {
            $query->where('type', $originalSection->type);
        }

        return $query->first();
    }

    private function deleteSectionVersion(PageBuilder $pageVersion, PageSectionBuilder $originalSection): int
    {
        $sectionTitle = $originalSection->loadMissing('tod')->tod->title;

        return $pageVersion->sections()
            ->where('sort', $originalSection->sort)
            ->whereHas('tod', static function (Builder $q) use ($sectionTitle): void {
                $q->where('title', $sectionTitle);
            })
            ->delete();
    }
}
