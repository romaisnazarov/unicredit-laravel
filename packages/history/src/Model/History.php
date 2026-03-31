<?php

declare(strict_types=1);

namespace Tech\History\Model;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Orchid\Attachment\Attachable;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;
use Tech\Auth\Platform\Models\User;

/**
 * @mixin IdeHelperHistory
 */
final class History extends Model
{
    use AsSource;
    use Attachable;
    use Filterable;
    use HasUuids;

    protected $fillable = [
        'id', 'locale', 'hash', 'type', 'historyable_type', 'historyable_id', 'data', 'user_id'
    ];

    protected $casts = [
        'data' => 'array'
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
