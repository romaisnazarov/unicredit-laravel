<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\UniversalCards;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Orchid\Attachment\Attachable;
use Orchid\Filters\Filterable;
use Orchid\Platform\Concerns\Sortable;
use Orchid\Screen\AsSource;
use Tech\MainKernel\Traits\Translation;

/**
 * @mixin IdeHelperUniversalCard
 */
class UniversalCard extends Model
{
    use AsSource;
    use Attachable;
    use Filterable;
    use HasUuids;
    use Sortable;
    use Translation;

    protected $fillable = [
        'active', 'sort', 'icon'
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(UniversalCardSectionCategory::class, 'universal_card_section_category_id', 'id');
    }

    public function getSortColumnName(): string
    {
        return 'sort';
    }
}
