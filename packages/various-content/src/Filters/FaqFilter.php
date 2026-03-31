<?php

declare(strict_types=1);

namespace Tech\Various\Content\Filters;

use Illuminate\Database\Eloquent\Builder;
use Tech\MainKernel\Filters\AbstractFilter;

class FaqFilter extends AbstractFilter
{
    public const string FAQ_GROUP_ID = 'faq_group_id';

    protected function getCallbacks(): array
    {
        return [
            self::FAQ_GROUP_ID => [$this, self::FAQ_GROUP_ID],
        ];
    }

    public static function faq_group_id(Builder $builder, string|array|int $value): void
    {
        $builder->whereIn(self::FAQ_GROUP_ID, is_array($value) ? $value : [$value]);
    }
}
