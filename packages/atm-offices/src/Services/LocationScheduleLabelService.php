<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Tech\Atm\Office\Model\LocationScheduleLabel;
use Tech\Atm\Office\Repositories\LocationScheduleLabelRepository;
use Tech\Page\Builder\Model\Contracts\HasTranslation;

readonly class LocationScheduleLabelService
{
    public function __construct(
        private LocationScheduleLabelRepository $repository,
    ) {
    }

    public function saveWithTranslationGroup(HasTranslation&Model $model, array $item, array $translations): ?string
    {
        if ($this->repository->saveFromPlatform($model, $item)) {
            $this->repository->saveTranslations($model, $translations);
        }

        return $model->getKey();
    }

    public function deleteByModel(LocationScheduleLabel $label): ?bool
    {
        return $this->repository->delete($label);
    }

    public function platformPagination(): LengthAwarePaginator
    {
        return $this->repository->platformPagination();
    }

    public function getForSelectField(): Collection
    {
        return $this->repository->getForSelectField()->pluck('tod.name', 'id');
    }
}
