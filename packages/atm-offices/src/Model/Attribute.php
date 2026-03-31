<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Model;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;
use Tech\Page\Builder\Model\Contracts\HasTranslation;
use Tech\MainKernel\Traits\Translation;

/**
 * @mixin IdeHelperAttribute
 */
class Attribute extends Model implements HasTranslation
{
    use AsSource;
    use Filterable;
    use HasUuids;
    use Translation;

    protected $fillable = [
        'id',
        'code',
        'sort',
        'type'
    ];
}
