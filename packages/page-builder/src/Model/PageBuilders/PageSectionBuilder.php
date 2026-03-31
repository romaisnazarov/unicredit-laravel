<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Model\PageBuilders;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Orchid\Attachment\Attachable;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;
use Tech\MainKernel\Traits\Translation;
use Tech\Page\Builder\Model\Menu\MenuType;
use Tech\Page\Builder\Model\MenuTypePageSectionBuilder;
use Tech\Various\Content\Models\Banners\Banner;
use Tech\Various\Content\Models\Banners\PageSectionBuilderBanner;
use Tech\Various\Content\Models\Partner\Partner;
use Tech\Various\Content\Models\Programs\Program;
use Tech\Various\Content\Models\ShortCode\PageSectionBuilderShortCode;
use Tech\Various\Content\Models\ShortCode\ShortCode;

/**
 * @mixin IdeHelperPageSectionBuilder
 */
final class PageSectionBuilder extends Model
{
    use AsSource;
    use Attachable;
    use Filterable;
    use HasUuids;
    /** @use Translation<PageSectionBuilderTranslation> */
    use Translation;

    public ?string $translationForeignKey = 'section_id';

    protected $fillable = [
        'id',
        'sort',
        'active',
        'type',
        'page_builder_id',
        'is_header',
        'search_index',
        'through',
        'template',
        'is_gradient'
    ];

    protected $casts = [
        'active' => 'boolean'
    ];

    public function getSortColumnName(): string
    {
        return 'sort';
    }

    public function getFullTitleAttribute(): string
    {
        if (!$this->relationLoaded('translation_or_default')) {
            $this->load('translation_or_default');
        }

        if (empty($this->translation_or_default?->title)) {
            return $this->type;
        }

        return sprintf('%s (%s)', $this->translation_or_default?->title, $this->type);
    }

    /**
     * @return BelongsTo<PageBuilder, $this>
     */
    public function page(): BelongsTo
    {
        return $this->belongsTo(PageBuilder::class, 'page_builder_id');
    }

    /**
     * @return BelongsToMany<MenuType, $this>
     */
    public function menu_types(): BelongsToMany
    {
        return $this->belongsToMany(MenuType::class);
    }

    /**
     * @return HasMany<MenuTypePageSectionBuilder, $this>
     */
    public function pivot_menu_types(): HasMany
    {
        return $this->hasMany(MenuTypePageSectionBuilder::class, 'page_section_builder_id', 'id');
    }

    /**
     * @return BelongsToMany<Partner, $this>
     */
    public function partners(): BelongsToMany
    {
        return $this->belongsToMany(Partner::class);
    }

    /**
     * @return BelongsToMany<Partner, $this>
     */
    public function banners(): BelongsToMany
    {
        return $this->belongsToMany(Banner::class, 'page_section_builder_banners')
            ->withPivot(['sort', 'template'])
            ->using(PageSectionBuilderBanner::class);
    }

    /**
     * @return BelongsToMany<Program, $this>
     */
    public function programs(): BelongsToMany
    {
        return $this->belongsToMany(Program::class);
    }

    public function short_codes(): BelongsToMany
    {
        return $this->belongsToMany(ShortCode::class)->using(PageSectionBuilderShortCode::class);
    }
}
