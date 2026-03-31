<?php

declare(strict_types=1);

namespace Tech\MainKernel\Traits;

use Illuminate\Database\Eloquent\Builder;
use Tech\MainKernel\Filters\FilterInterface;

trait EntityFilterable
{
    public function scopeEntityFilter(Builder $builder, FilterInterface $filter): Builder
    {
        $filter->apply($builder);

        return $builder;
    }
}
