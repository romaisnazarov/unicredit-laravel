<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Model;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;

/**
 * @mixin IdeHelperLocationSchedule
 */
class LocationSchedule extends Model
{
    use AsSource;
    use Filterable;
    use HasUuids;

    protected $fillable = [
        'id', 'raw_schedule', 'hash',
    ];

    public function schedule_items(): HasMany
    {
        return $this->hasMany(LocationScheduleItem::class, 'location_schedule_id');
    }

    public function locations(): BelongsToMany
    {
        return $this->belongsToMany(Location::class, 'location_location_schedule', 'location_schedule_id', 'location_id');
    }
}
