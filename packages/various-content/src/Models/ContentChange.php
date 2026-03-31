<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Tech\Auth\Platform\Models\User;

/**
 * @method \Illuminate\Database\Eloquent\Builder|ContentChange forUser($userId)
 * @method \Illuminate\Database\Eloquent\Builder|ContentChange processed()
 * @method \Illuminate\Database\Eloquent\Builder|ContentChange unprocessed()
 *
 * @mixin IdeHelperContentChange
 */
class ContentChange extends Model
{
    protected $table = 'content_changes';

    protected $fillable = [
        'user_id',
        'model_class',
        'model_id',
        'slug',
        'action',
        'processed_at'
    ];

    protected $casts = [
        'processed_at' => 'datetime'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeUnprocessed($query)
    {
        return $query->whereNull('processed_at');
    }

    public function scopeProcessed($query)
    {
        return $query->whereNotNull('processed_at');
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}
