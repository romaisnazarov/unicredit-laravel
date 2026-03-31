<?php

declare(strict_types=1);

namespace Tech\Various\Content\Filters;

use Illuminate\Database\Eloquent\Builder;
use Tech\MainKernel\Filters\AbstractFilter;

class InformationItemFilter extends AbstractFilter
{
    public const string INFORMATION_ID = 'information_id';
    public const string INFORMATION_TAB_ID = 'information_tab_id';

    protected function getCallbacks(): array
    {
        return [
            self::INFORMATION_ID => [$this, self::INFORMATION_ID],
            self::INFORMATION_TAB_ID => [$this, self::INFORMATION_TAB_ID]
        ];
    }

    public function information_id(Builder $builder, $value): void
    {
        $builder->whereIn(self::INFORMATION_ID, is_array($value) ? $value : [$value]);
    }

    public function information_tab_id(Builder $builder, $value): void
    {
        $builder->whereIn(self::INFORMATION_TAB_ID, is_array($value) ? $value : [$value]);
    }
}
