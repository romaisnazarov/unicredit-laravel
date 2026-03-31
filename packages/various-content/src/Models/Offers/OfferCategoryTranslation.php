<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Offers;

use Illuminate\Database\Eloquent\Model;
use Tech\MainKernel\Traits\Translatable;

/**
 * @mixin IdeHelperOfferCategoryTranslation
 */
final class OfferCategoryTranslation extends Model
{
    use Translatable;

    public $timestamps = false;

    /** @var list<string> */
    protected $fillable = [
        'title',
        'offer_category_id',
        'locale',
        'data'
    ];

    protected $casts = [
        'data' => 'array'
    ];
}
