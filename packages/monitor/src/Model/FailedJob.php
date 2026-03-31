<?php

declare(strict_types=1);

namespace Tech\Monitor\Model;

use Illuminate\Database\Eloquent\Model;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;

/**
 * @mixin IdeHelperFailedJob
 */
class FailedJob extends Model
{
    use AsSource;
    use Filterable;

    protected $casts = [
        'failed_at' => 'datetime',
        'payload' => 'array',
    ];
}
