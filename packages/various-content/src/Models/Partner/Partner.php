<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Partner;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Orchid\Attachment\Attachable;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;
use Tech\MainKernel\Traits\Translation;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Various\Content\Models\Information\InformationItem;

/**
 * @mixin IdeHelperPartner
 */
final class Partner extends Model
{
    use AsSource;
    use Attachable;
    use Filterable;
    use HasUuids;
    /** @use Translation<PartnerTranslation> */
    use Translation;

    /** @var list<string> */
    protected $fillable = [
        'active',
        'sort',
        'sections',
    ];

    public function getFullTitleAttribute(): string
    {
        if (!$this->relationLoaded('translation_or_default')) {
            $this->load('translation_or_default');
        }

        if (empty($this->translation_or_default?->title)) {
            return $this->id;
        }

        return sprintf('%s (%s)', $this->translation_or_default->title, $this->id);
    }

    /**
     * @return BelongsToMany<PageSectionBuilder, $this>
     */
    public function sections(): BelongsToMany
    {
        return $this->belongsToMany(PageSectionBuilder::class);
    }

    /**
     * @return BelongsToMany<InformationItem, $this>
     */
    public function informationItems(): BelongsToMany
    {
        return $this->belongsToMany(InformationItem::class);
    }
}
