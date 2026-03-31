<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Model;

use Illuminate\Database\Eloquent\Model;
use Tech\Page\Builder\Model\Contracts\ModelTranslation;
use Tech\MainKernel\Traits\Translatable;

/**
 * @mixin IdeHelperAttributeTranslation
 */
class AttributeTranslation extends Model implements ModelTranslation
{
    use Translatable;

    public $timestamps = false;

    protected $fillable = [
        'name', 'locale', 'attribute_id'
    ];
}
