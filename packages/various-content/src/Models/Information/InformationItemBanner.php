<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Information;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Orchid\Filters\Filterable;
use Orchid\Platform\Concerns\Sortable;
use Orchid\Screen\AsSource;
use Tech\Various\Content\Models\Banners\Banner;

/**
 * @mixin IdeHelperInformationItemBanner
 */
class InformationItemBanner extends Model
{
    use AsSource;
    use Filterable;
    use Sortable;

    public $timestamps = false;
    protected $fillable = [
        'information_item_id',
        'banner_id',
        'sort',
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
