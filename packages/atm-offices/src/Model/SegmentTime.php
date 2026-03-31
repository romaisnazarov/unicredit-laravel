<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Model;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;

/**
 * @mixin IdeHelperSegmentTime
 */
class SegmentTime extends Model
{
    use AsSource;
    use Filterable;
    use HasUuids;

    protected $fillable = [
        'id', 'day', 'start', 'end',
    ];
}
