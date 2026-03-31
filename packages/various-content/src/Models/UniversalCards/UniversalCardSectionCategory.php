<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\UniversalCards;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Orchid\Filters\Filterable;
use Orchid\Filters\Types\Like;
use Orchid\Filters\Types\Where;
use Orchid\Screen\AsSource;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;

/**
 * @mixin IdeHelperUniversalCardSectionCategory
 */
class UniversalCardSectionCategory extends Model
{
    use AsSource;
    use Filterable;
    use HasUuids;

    protected $fillable = [
        'title'
    ];

    protected array $allowedFilters = [
        'id' => Where::class,
        'title' => Like::class,
    ];

    public function cards(): HasMany
    {
        return $this->hasMany(UniversalCard::class);
    }

    /**
     * @return BelongsToMany<PageSectionBuilder, $this>
     */
    public function pageSectionBuilders(): BelongsToMany
    {
        return $this->belongsToMany(
            PageSectionBuilder::class,
            'page_section_universal_card_categories',
            'category_card_id',
            'page_section_builder_id'
        );
    }
}
