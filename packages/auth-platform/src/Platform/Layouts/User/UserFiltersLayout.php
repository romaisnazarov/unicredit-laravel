<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Platform\Layouts\User;

use Orchid\Filters\Filter;
use Orchid\Screen\Layouts\Selection;
use Tech\Auth\Platform\Platform\Filters\RoleFilter;

//todo: check need and delete
final class UserFiltersLayout extends Selection
{
    /**
     * @return string[]|Filter[]
     */
    public function filters(): array
    {
        return [
            RoleFilter::class,
        ];
    }
}
