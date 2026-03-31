<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Model;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;
use Tech\MainKernel\Traits\EntityFilterable;

/**
 * @mixin IdeHelperLocation
 */
class Location extends Model
{
    use AsSource;
    use EntityFilterable;
    use Filterable;
    use HasUuids;

    protected $fillable = [
        'ext_id',
        'name',
        'description',
        'type',
        'address',
        'lat',
        'lon',
        'locale',
        'hash',
        'description',
        'timezone'
    ];

    public function attribute_values(): BelongsToMany
    {
        return $this->belongsToMany(AttributeValue::class);
    }

    public function segment_times(): BelongsToMany
    {
        return $this->belongsToMany(SegmentTime::class);
    }

    public function schedules(): BelongsToMany
    {
        return $this->belongsToMany(LocationSchedule::class, 'location_location_schedule', 'location_id', 'location_schedule_id');
    }
}
