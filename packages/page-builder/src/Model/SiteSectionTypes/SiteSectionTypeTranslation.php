<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Model\SiteSectionTypes;

use Illuminate\Database\Eloquent\Model;
use Tech\MainKernel\Traits\Translatable;

/**
 * @mixin IdeHelperSiteSectionTypeTranslation
 */
final class SiteSectionTypeTranslation extends Model
{
    use Translatable;

    public $timestamps = false;

    protected $fillable = [
        'title', 'locale', 'site_section_type_id'
    ];
}
