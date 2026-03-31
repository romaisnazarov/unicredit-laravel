<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Information;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Orchid\Filters\Filterable;
use Orchid\Filters\Types\Like;
use Orchid\Screen\AsSource;

/**
 * @mixin IdeHelperInformation
 */
class Information extends Model
{
    use AsSource;
    use Filterable;
    use HasUuids;

    protected $fillable = [
        'id', 'title', 'tab_count', 'tab_mobile_type'
    ];

    protected array $allowedFilters = [
        'title' => Like::class,
    ];

    public function sorts(): HasMany
    {
        return $this->hasMany(InformationTabSort::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InformationItem::class);
    }
}
