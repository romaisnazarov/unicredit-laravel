<?php

declare(strict_types=1);

namespace Tech\Monitor\Model;

use Illuminate\Database\Eloquent\Model;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;

/**
 * @mixin IdeHelperReportProcess
 */
class ReportProcess extends Model
{
    use AsSource;
    use Filterable;

    protected $fillable = [
        'name',
        'dc',
        'state',
        'info',
        'error_info'
    ];
}
