<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Banners;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Orchid\Filters\Filterable;
use Orchid\Platform\Concerns\Sortable;
use Orchid\Screen\AsSource;

/**
 * @mixin IdeHelperPageSectionBuilderBanner
 */
final class PageSectionBuilderBanner extends Pivot
{
    use AsSource;
    use Filterable;
    use Sortable;

    public $table = 'page_section_builder_banners';

    public $incrementing = true;

    public $timestamps = false;

    protected $fillable = [
        'page_section_builder_id',
        'banner_id',
        'sort',
        'template'
    ];

    public function getSortColumnName(): string
    {
        return 'sort';
    }

    public function banner(): BelongsTo
    {
        return $this->belongsTo(Banner::class);
    }
}
