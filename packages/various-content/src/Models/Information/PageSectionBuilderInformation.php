<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Information;

use Illuminate\Database\Eloquent\Model;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;

/**
 * @mixin IdeHelperPageSectionBuilderInformation
 */
class PageSectionBuilderInformation extends Model
{
    use AsSource;
    use Filterable;

    protected $fillable = [
        'page_section_builder_id', 'information_id'
    ];
}
