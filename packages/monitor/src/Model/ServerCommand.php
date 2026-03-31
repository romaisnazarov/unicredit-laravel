<?php

declare(strict_types=1);

namespace Tech\Monitor\Model;

use Illuminate\Database\Eloquent\Model;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;

/**
 * @mixin IdeHelperServerCommand
 */
class ServerCommand extends Model
{
    use AsSource;
    use Filterable;

    protected $fillable = [
        'dc', 'name', 'slug', 'status', 'output', 'executed_at'
    ];
}
