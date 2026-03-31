<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Model;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperMenuTypePageSectionBuilder
 */
final class MenuTypePageSectionBuilder extends Model
{
    protected $table = 'menu_type_page_section_builder';
    protected $fillable = ['menu_type_id', 'page_section_builder_id', 'position'];
    public $timestamps = false;

    public function delete()
    {
        return self::where('menu_type_id', $this->menu_type_id)
            ->where('page_section_builder_id', $this->page_section_builder_id)
            ->where('position', $this->position)
            ->delete();
    }
}
