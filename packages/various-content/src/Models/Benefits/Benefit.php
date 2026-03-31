<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Benefits;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Orchid\Filters\Filterable;
use Orchid\Filters\Types\Like;
use Orchid\Screen\AsSource;
use Tech\MainKernel\Traits\Translation;

/**
 * @mixin IdeHelperBenefit
 */
class Benefit extends Model
{
    use AsSource;
    use Filterable;
    use HasUuids;
    /** @use Translation<BenefitTranslation> */
    use Translation;

    protected $fillable = [
        'id',
        'active'
    ];

    protected array $allowedFilters = [
        'title' => Like::class,
    ];
}
