<?php

declare(strict_types=1);

namespace Tech\Various\Content\Repositories\Benefits;

use Illuminate\Database\Eloquent\Collection;
use Tech\Various\Content\Models\Benefits\InformationItemBenefit;

final class InformationBenefitRepository
{
    public function __construct(
        private InformationItemBenefit $model
    ) {
    }

    public function multiInsert(array $data): bool
    {
        return $this->model->insert($data);
    }

    public function getBySectionId(string $sectionId): Collection
    {
        return $this->model::query()->where('information_item_id', $sectionId)->get();
    }

    public function getItemsIdBySectionId(string $sectionId): Collection
    {
        return $this->model::query()->select(['benefit_id'])->where('information_item_id', $sectionId)->get();
    }

    public function multiDelete(array $id)
    {
        return $this->model->whereIn('id', $id)->delete();
    }
}
