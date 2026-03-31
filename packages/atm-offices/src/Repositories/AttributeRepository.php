<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Repositories;

use Illuminate\Pagination\LengthAwarePaginator;
use Tech\Atm\Office\Model\Attribute;
use Tech\Page\Builder\Traits\DeleteRepo;
use Tech\Page\Builder\Traits\SaveTranslationPlatformRepo;

class AttributeRepository
{
    use DeleteRepo;
    use SaveTranslationPlatformRepo;

    public function __construct(
        protected Attribute $model
    ) {
    }

    public function platformPagination(): LengthAwarePaginator
    {
        return $this->model::query()
            ->with(['translations'])
            ->defaultSort('created_at', 'desc')
            ->paginate();
    }
}
