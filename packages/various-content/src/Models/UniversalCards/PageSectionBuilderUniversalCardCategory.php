<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\UniversalCards;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperPageSectionBuilderUniversalCardCategory
 */
class PageSectionBuilderUniversalCardCategory extends Model
{
    protected $table = 'page_section_universal_card_categories';

    public $timestamps = false;

    protected $fillable = [
        'page_section_builder_id', 'category_card_id'
    ];
}
