<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Model;

use Illuminate\Database\Eloquent\Model;
use Tech\MainKernel\Traits\Translatable;
use Tech\Page\Builder\Model\Contracts\ModelTranslation;

/**
 * @mixin IdeHelperLocationScheduleLabelTranslation
 */
class LocationScheduleLabelTranslation extends Model implements ModelTranslation
{
    use Translatable;

    public $timestamps = false;

    protected $fillable = [
        'name', 'locale', 'location_schedule_label_id'
    ];
}
