<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Model;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;
use Tech\MainKernel\Traits\Translation;
use Tech\Page\Builder\Model\Contracts\HasTranslation;

/**
 * @mixin IdeHelperLocationScheduleLabel
 */
class LocationScheduleLabel extends Model implements HasTranslation
{
    use AsSource;
    use Filterable;
    use HasUuids;
    use Translation;

    protected $fillable = ['id'];
}
