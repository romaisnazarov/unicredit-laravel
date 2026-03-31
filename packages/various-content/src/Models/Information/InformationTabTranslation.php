<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Information;

use Illuminate\Database\Eloquent\Model;
use Tech\MainKernel\Traits\Translatable;

/**
 * @mixin IdeHelperInformationTabTranslation
 */
class InformationTabTranslation extends Model
{
    use Translatable;

    public $timestamps = false;

    protected $fillable = [
        'title',
        'subtitle',
        'information_tab_id',
        'locale'
    ];
}
