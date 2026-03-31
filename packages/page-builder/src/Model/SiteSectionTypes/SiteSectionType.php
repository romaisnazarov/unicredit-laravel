<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Model\SiteSectionTypes;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Orchid\Attachment\Attachable;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;
use Tech\MainKernel\Traits\Translation;
use Tech\Page\Builder\Enums\TechnicalPage;
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;

/**
 * @mixin IdeHelperSiteSectionType
 */
final class SiteSectionType extends Model
{
    use AsSource;
    use Attachable;
    use Filterable;
    use HasUuids;
    /** @use Translation<SiteSectionTypeTranslation> */
    use Translation;

    public ?string $translationForeignKey = 'site_section_type_id';

    protected $fillable = [
        'id',
        'code',
        'active',
        'sort'
    ];

    /**
     * @return HasOne<PageBuilder, $this>
     */
    public function top_page(): HasOne
    {
        return $this
            ->hasOne(PageBuilder::class, 'site_section_type_id')
            ->whereNull('parent_id')
            ->whereNotIn('id', TechnicalPage::allIds())
            ->where('active', true)
            ->where('is_draft_version', false)
            ->whereNull('copy_id')
            ->orderBy('sort');
    }
}
