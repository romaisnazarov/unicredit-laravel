<?php

declare(strict_types=1);

namespace Tech\Various\Content\Repositories\Programs;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Various\Content\Models\Programs\PageSectionBuilderProgramCategory;
use Tech\Various\Content\Models\Programs\ProgramCategories;

final class PageSectionBuilderProgramCategoryRepository
{
    public function __construct(
        private PageSectionBuilderProgramCategory $model,
        private ProgramCategories $programCategoriesModel,
    ) {
    }

    public function sync(PageSectionBuilder $pageSectionBuilder, array $data): array
    {
        return $this->pageSectionBuilderRelation($pageSectionBuilder)->sync($data);
    }

    public function getCategoriesIdBySectionBuilder(PageSectionBuilder $pageSectionBuilder): Collection
    {
        return $this->pageSectionBuilderRelation($pageSectionBuilder)->get([])->pluck('pivot.program_category_id');
    }

    private function pageSectionBuilderRelation(PageSectionBuilder $pageSectionBuilder): BelongsToMany
    {
        return $pageSectionBuilder->belongsToMany(
            $this->programCategoriesModel::class,
            $this->model->getTable(),
            'section_builder_id',
            'program_category_id'
        );
    }
}
