<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Repositories\Pages;

use Tech\Page\Builder\Dto\PageOpenSearchDto;
use Tech\Page\Builder\Model\OpenSearch\Pages\Page;

final class PageOpenSearchRepository
{
    public function __construct(private Page $model)
    {
    }

    public function get(array $columns = ['*'])
    {
        return $this->model->query($columns)->get();
    }

    public function create(PageOpenSearchDto $item)
    {
        $this->model = $this->model->create($item->toArray());
        return $this->model;
    }

    public function deleteByLocal(string $local): void
    {
        $this->model->query()->where('local', $local)->delete();
    }

    /*
     * $this->searchBySiteSection('пресс', ['bf291314-09d9-47ac-aa68-a203759f6256'], 'ru');
     * */

    public function searchBySiteSection(string $q, array $siteSectionId, string $local)
    {
        return $this->model::phrase($q)->where('locale', $local)
            ->whereIn('site_section_id', $siteSectionId)
            ->search();
    }
}
