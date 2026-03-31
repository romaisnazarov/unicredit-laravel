<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Orchid\Filters\Filterable;
use Orchid\Platform\Models\Role;
use Orchid\Screen\AsSource;

//todo: check need and delete
/**
 * @mixin IdeHelperExternalRole
 */
class ExternalRole extends Model
{
    use AsSource;
    use Filterable;
    use HasUuids;

    protected $fillable = [
        'name',
        'external_id',
        'source',
        'role_id'
    ];

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }
}
