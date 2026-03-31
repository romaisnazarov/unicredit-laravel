<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Offers;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Orchid\Attachment\Attachable;
use Orchid\Filters\Filterable;
use Orchid\Platform\Concerns\Sortable;
use Orchid\Screen\AsSource;
use Tech\MainKernel\Traits\Translation;

/**
 * @mixin IdeHelperOffer
 */
final class Offer extends Model
{
    use AsSource;
    use Attachable;
    use Filterable;
    use HasUuids;
    use Sortable;
    /** @use Translation<OfferTranslation> */
    use Translation;

    public ?string $translationForeignKey = 'offer_id';

    /** @var list<string> */
    protected $fillable = [
        'id',
        'active',
        'sort',
        'type',
        'offer_category_id'
    ];

    public function offer_category(): BelongsTo
    {
        return $this->belongsTo(OfferCategory::class);
    }

    public function getSortColumnName(): string
    {
        return 'sort';
    }
}
