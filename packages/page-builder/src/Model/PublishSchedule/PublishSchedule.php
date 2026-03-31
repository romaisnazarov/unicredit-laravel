<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Model\PublishSchedule;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Orchid\Attachment\Attachable;
use Orchid\Screen\AsSource;

/**
 * @mixin IdeHelperPublishSchedule
 */
class PublishSchedule extends Model
{
    use AsSource;
    use Attachable;
    use HasUuids;

    protected $fillable = [
        'id',
        'active',
        'model_id',
        'model_type',
        'status',
        'publish_date',
        'start_date',
        'author',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function model(): MorphTo
    {
        return $this->morphTo();
    }
}
