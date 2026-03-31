<?php

declare(strict_types=1);

namespace Tech\Various\Content\Repositories\Benefits;

use Illuminate\Database\Eloquent\Collection;
use Tech\Various\Content\Models\Benefits\PageSectionBuilderBenefit;

final class PageSectionBuilderBenefitRepository
{
    public function __construct(
        private PageSectionBuilderBenefit $model
    ) {
    }

    public function multiInsert(array $data): bool
    {
        return $this->model->insert($data);
    }

    public function getBySectionId(string $sectionId): Collection
    {
        return $this->model::query()->where('page_section_builder_id', $sectionId)->get();
    }

    public function getItemsIdBySectionId(string $sectionId): Collection
    {
        return $this->model::query()->select(['benefit_id'])->where('page_section_builder_id', $sectionId)->get();
    }

    public function multiDelete(array $id)
    {
        return $this->model->whereIn('id', $id)->delete();
    }
}
