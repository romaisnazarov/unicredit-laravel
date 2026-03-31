<?php

declare(strict_types=1);

namespace Tech\Various\Content\Repositories\Programs;

use Illuminate\Database\Eloquent\Collection;
use Tech\Various\Content\Models\Programs\PageSectionBuilderProgram;

final class PageSectionBuilderProgramRepository
{
    public function __construct(
        private PageSectionBuilderProgram $model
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
        return $this->model::query()->select(['program_id'])->where('page_section_builder_id', $sectionId)->get();
    }

    public function multiDelete(array $id)
    {
        return $this->model->whereIn('id', $id)->delete();
    }
}
