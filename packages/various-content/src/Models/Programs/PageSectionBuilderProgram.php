<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Programs;

use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @mixin IdeHelperPageSectionBuilderProgram
 */
class PageSectionBuilderProgram extends Pivot
{
    public $timestamps = false;

    protected $fillable = [
        'page_section_builder_id',
        'program_id'
    ];
}
