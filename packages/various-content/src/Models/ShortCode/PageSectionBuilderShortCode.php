<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\ShortCode;

use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @mixin IdeHelperPageSectionBuilderShortCode
 */
class PageSectionBuilderShortCode extends Pivot
{
    protected $fillable = [
        'page_section_builder_id',
        'short_code_id',
        'count'
    ];
}
