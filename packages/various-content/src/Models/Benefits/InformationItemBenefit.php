<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Benefits;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperInformationItemBenefit
 */
class InformationItemBenefit extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'information_item_id',
        'benefit_id'
    ];
}
