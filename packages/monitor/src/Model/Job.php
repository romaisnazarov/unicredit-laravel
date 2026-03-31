<?php

declare(strict_types=1);

namespace Tech\Monitor\Model;

use Illuminate\Database\Eloquent\Model;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;

/**
 * @mixin IdeHelperJob
 */
class Job extends Model
{
    use AsSource;
    use Filterable;
}
