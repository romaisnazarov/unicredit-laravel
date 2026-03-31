<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Tech\Atm\Office\Model\Attribute;
use Tech\Atm\Office\Repositories\AttributeRepository;
use Tech\Page\Builder\Model\Contracts\HasTranslation;

class AttributeService
{
    public function __construct(
        protected AttributeRepository $repository,
    ) {
    }

    public function saveWithTranslationGroup(HasTranslation&Model $model, array $item, array $translations): ?string
    {
        if ($this->repository->saveFromPlatform($model, $item)) {
            $this->repository->saveTranslations($model, $translations);
        }

        return $model->getKey();
    }

    public function platformPagination(): LengthAwarePaginator
    {
        return $this->repository->platformPagination();
    }

    public function deleteByModel(Attribute $value): ?bool
    {
        return $this->repository->delete($value);
    }
}
