<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Offers;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Orchid\Attachment\Attachable;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;
use Tech\MainKernel\Traits\Translation;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;

/**
 * @mixin IdeHelperOfferCategory
 */
final class OfferCategory extends Model
{
    use AsSource;
    use Attachable;
    use Filterable;
    use HasUuids;

    /** @use Translation<OfferCategoryTranslation> */
    use Translation;

    public ?string $translationForeignKey = 'offer_category_id';

    /** @var list<string> */
    protected $fillable = [
        'active',
        'sort',
        'page_section_builder_id'
    ];

    public function section(): BelongsTo
    {
        return $this->belongsTo(PageSectionBuilder::class, 'page_section_builder_id');
    }
}
