<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\ShortCode;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Orchid\Screen\AsSource;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;

/**
 * @mixin IdeHelperShortCode
 */
class ShortCode extends Model
{
    use AsSource;
    use HasUuids;

    protected $fillable = [
        'id',
        'short_code',
        'value'
    ];

    public function sections(): BelongsToMany
    {
        return $this->belongsToMany(PageSectionBuilder::class)->using(PageSectionBuilderShortCode::class);
    }
}
