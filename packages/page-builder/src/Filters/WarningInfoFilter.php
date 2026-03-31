<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Filters;

use Tech\MainKernel\Filters\AbstractFilter;
use Illuminate\Database\Eloquent\Builder;

final class WarningInfoFilter extends AbstractFilter
{
    protected const string LOCALES = 'locales';
    protected const string SITE_SECTION_TYPES = 'site_section_types';


    protected function getCallbacks(): array
    {
        return [
            self::LOCALES => [$this, self::LOCALES],
            self::SITE_SECTION_TYPES => [$this, self::SITE_SECTION_TYPES]
        ];
    }

    public function locales(Builder $builder, array $value): void
    {
        $builder->whereJsonContains(self::LOCALES, $value);
    }

    public function site_section_types(Builder $builder, array $value): void
    {
        $builder->whereJsonContains(self::SITE_SECTION_TYPES, $value);
    }
}
