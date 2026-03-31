<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Information;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Orchid\Filters\Filterable;
use Orchid\Filters\Types\Like;
use Orchid\Screen\AsSource;
use Tech\MainKernel\Traits\Translation;

/**
 * @mixin IdeHelperInformationTab
 */
class InformationTab extends Model
{
    use AsSource;
    use Filterable;
    use HasUuids;

    /** @use Translation<InformationTabTranslation> */
    use Translation;

    protected $fillable = [
        'id', 'template'
    ];

    protected array $allowedFilters = [
        'title' => Like::class,
    ];

    public function items(): Builder|HasMany
    {
        return $this->hasMany(InformationItem::class);
    }
}
