<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Model;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;

/**
 * @mixin IdeHelperImport
 */
class Import extends Model
{
    use AsSource;
    use Filterable;
    use HasUuids;

    protected $fillable = [
        'id',
        'name',
        'type',
        'request',
        'mapping',
    ];

    protected $casts = [
        'request' => 'array',
        'mapping' => 'array'
    ];
}
