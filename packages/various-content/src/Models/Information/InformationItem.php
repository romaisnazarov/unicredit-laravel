<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Information;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Orchid\Filters\Filterable;
use Orchid\Platform\Concerns\Sortable;
use Orchid\Screen\AsSource;
use Tech\MainKernel\Traits\EntityFilterable;
use Tech\MainKernel\Traits\OnePictureAttachable;
use Tech\MainKernel\Traits\Translation;
use Tech\Various\Content\Enums\AttachmentType;
use Tech\Various\Content\Models\Banners\Banner;
use Tech\Various\Content\Models\Benefits\Benefit;
use Tech\Various\Content\Models\Documents\Document;
use Tech\Various\Content\Models\Partner\Partner;
use Tech\Various\Content\Models\Programs\Program;
use Tech\Various\Content\Models\UniversalCards\UniversalCardSectionCategory;

/**
 * @mixin IdeHelperInformationItem
 */
class InformationItem extends Model
{
    use AsSource;
    use EntityFilterable;
    use Filterable;
    use HasUuids;
    use OnePictureAttachable;
    use Sortable;
    /** @use Translation<InformationItemTranslation> */
    use Translation;

    protected $fillable = [
        'id', 'active', 'sort', 'type', 'information_id', 'information_tab_id', 'template'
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

    public function documents(): BelongsToMany
    {
        return $this->belongsToMany(Document::class, 'information_item_documents', 'information_item_id', 'document_id');
    }

    public function programs(): BelongsToMany
    {
        return $this->belongsToMany(Program::class, 'information_item_programs', 'information_item_id', 'program_id');
    }

    public function universalCardCategory(): BelongsToMany
    {
        return $this->belongsToMany(UniversalCardSectionCategory::class, 'information_item_universal_card_categories', 'information_item_id', 'universal_card_category_id');
    }

    public function banners(): BelongsToMany
    {
        return $this->belongsToMany(Banner::class, 'information_item_banners', 'information_item_id', 'banner_id');
    }

    public function informations(): BelongsToMany
    {
        return $this->belongsToMany(Information::class, 'information_item_information', 'information_item_id', 'information_id');
    }

    public function benefits(): BelongsToMany
    {
        return $this->belongsToMany(Benefit::class, 'information_item_benefits', 'information_item_id', 'benefit_id');
    }

    /**
     * @return BelongsToMany<Partner, $this>
     */
    public function partners(): BelongsToMany
    {
        return $this->belongsToMany(Partner::class);
    }

    protected static function pictureGroupType(): AttachmentType
    {
        return AttachmentType::INFORMATION_ITEM;
    }
}
