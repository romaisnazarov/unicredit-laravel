<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Repositories;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Tech\Atm\Office\Model\LocationScheduleLabel;
use Tech\Page\Builder\Traits\DeleteRepo;
use Tech\Page\Builder\Traits\SaveTranslationPlatformRepo;

readonly class LocationScheduleLabelRepository
{
    use DeleteRepo;
    use SaveTranslationPlatformRepo;

    public function __construct(
        private LocationScheduleLabel $model
    ) {
    }

    public function getForSelectField(): Collection
    {
        return $this->model->query()->with(['tod'])->get();
    }

    public function platformPagination(): LengthAwarePaginator
    {
        return $this->model::query()
            ->with(['translations'])
            ->defaultSort('created_at', 'desc')
            ->paginate();
    }
}
