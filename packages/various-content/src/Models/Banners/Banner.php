<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Banners;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Laravel\Scout\Searchable;
use Orchid\Attachment\Attachable;
use Orchid\Filters\Filterable;
use Orchid\Filters\Types\Like;
use Orchid\Screen\AsSource;
use Tech\MainKernel\Traits\Translation;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Model\Settings\Setting;
use Tech\Various\Content\Presenters\BannerPresenter;

/**
 * @mixin IdeHelperBanner
 */
final class Banner extends Model
{
    use AsSource;
    use Attachable;
    use Filterable;
    use HasUuids;
    use Searchable;
    /** @use Translation<BannerTranslation> */
    use Translation;

    /** @var list<string> */
    protected $fillable = [
        'id',
        'active',
        'sort',
        'page_section_builder_id',
        'setting_icon_id',
    ];

    protected array $allowedFilters = [
        'title' => Like::class,
    ];

    /**
     * @return BelongsToMany<PageSectionBuilder, $this>
     */
    public function sections(): BelongsToMany
    {
        return $this->belongsToMany(
            PageSectionBuilder::class,
            'page_section_builder_banners',
            'banner_id',
            'page_section_builder_id'
        )->withPivot(['sort', 'template']);
    }

    /**
     * @return BelongsTo<Setting, $this>
     */
    public function settingIcon(): BelongsTo
    {
        return $this->belongsTo(Setting::class, 'setting_icon_id', 'id');
    }


    public function toSearchableArray(): array
    {
        $this->loadMissing(['tod']);

        return [
            'id' => $this->id,
            'title' => $this->tod?->title,
            'description' => $this->tod?->description,
            'active' => $this->active,
        ];
    }

    public function shouldBeSearchable(): bool
    {
        return $this->exists && $this->active;
    }

    public function presenter(): BannerPresenter
    {
        return new BannerPresenter($this);
    }
}
