<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Programs;

use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @mixin IdeHelperPageSectionBuilderProgramCategory
 */
class PageSectionBuilderProgramCategory extends Pivot
{
    public $timestamps = false;

    protected $table = 'page_section_builder_program_categories';

    protected $fillable = [
        'section_builder_id',
        'program_category_id',
    ];
}
