<?php

declare(strict_types=1);

namespace Tech\Various\Content\Repositories\Banners;

use Illuminate\Database\Eloquent\Collection;
use Tech\Various\Content\Models\Banners\PageSectionBuilderBanner;

final class PageSectionBuilderBannerRepository
{
    public function __construct(
        public PageSectionBuilderBanner $model
    ) {
    }


    public function multiInsert(array $data): bool
    {
        return $this->model->insert($data);
    }

    public function getBySectionId(string $sectionId): Collection
    {
        return $this->model::query()
            ->with([
                'banner' => static fn ($query) => $query->with(['tod'])
            ])
            ->where('page_section_builder_id', $sectionId)
            ->orderBy('sort')
            ->get();
    }

    /**
     * @return Collection<int, PageSectionBuilderBanner>
     */
    public function getBannersIdBySectionId(string $sectionId): Collection
    {
        return $this->model::query()
            ->select(['banner_id', 'template'])
            ->where('page_section_builder_id', $sectionId)
            ->orderBy('sort')
            ->get();
    }

    public function multiDelete(array $id)
    {
        return $this->model->whereIn('id', $id)->delete();
    }
}
