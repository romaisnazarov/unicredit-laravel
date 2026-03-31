<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Faq;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperPageSectionBuilderFaqGroup
 */
class PageSectionBuilderFaqGroup extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'page_section_builder_id',
        'faq_group_id'
    ];
}
