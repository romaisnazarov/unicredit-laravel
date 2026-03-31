<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Information;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Orchid\Filters\Filterable;
use Orchid\Platform\Concerns\Sortable;
use Orchid\Screen\AsSource;

/**
 * @mixin IdeHelperInformationTabSort
 */
class InformationTabSort extends Model
{
    use AsSource;
    use Filterable;
    use HasUuids;
    use Sortable;

    public $timestamps = false;

    protected $fillable = [
        'active', 'sort', 'information_tab_id'
    ];

    public function tab(): BelongsTo
    {
        return $this->belongsTo(InformationTab::class, 'information_tab_id');
    }

    public function information(): BelongsTo
    {
        return $this->belongsTo(Information::class);
    }

    public function getSortColumnName(): string
    {
        return 'sort';
    }

    public function getTitleAttribute(): string
    {
        if (!$this->relationLoaded('tab')) {
            $this->load('tab.tod');
        }

        return $this->tab?->tod?->title ?? '';
    }
}
