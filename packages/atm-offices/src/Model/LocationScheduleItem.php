<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;

/**
 * @mixin IdeHelperLocationScheduleItem
 */
class LocationScheduleItem extends Model
{
    use AsSource;
    use Filterable;

    protected $fillable = [
        'id',
        'location_schedule_id',
        'location_schedule_label_id',
        'segment_time_id'
    ];


    public function location_schedule_label(): BelongsTo
    {
        return $this->belongsTo(LocationScheduleLabel::class);
    }

    public function segment_time(): BelongsTo
    {
        return $this->belongsTo(SegmentTime::class);
    }
}
