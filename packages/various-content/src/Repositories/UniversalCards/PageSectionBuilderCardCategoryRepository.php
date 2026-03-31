<?php

declare(strict_types=1);

namespace Tech\Various\Content\Repositories\UniversalCards;

use Illuminate\Database\Eloquent\Collection;
use Tech\Various\Content\Models\UniversalCards\PageSectionBuilderUniversalCardCategory;

class PageSectionBuilderCardCategoryRepository
{
    public function __construct(
        protected PageSectionBuilderUniversalCardCategory $model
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

    public function getCategoryCardsIdBySectionId(string $sectionId): Collection
    {
        return $this->model::query()->select(['category_card_id'])->where('page_section_builder_id', $sectionId)->get();
    }

    public function multiDelete(array $id)
    {
        return $this->model->whereIn('id', $id)->delete();
    }
}
