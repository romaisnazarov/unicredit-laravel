<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Model\PageBuilders;

use Illuminate\Database\Eloquent\Model;
use Tech\MainKernel\Traits\Translatable;

/**
 * @mixin IdeHelperPageBuilderTranslation
 */
final class PageBuilderTranslation extends Model
{
    use Translatable;

    public $timestamps = false;

    protected $fillable = [
        'title',
        'description',
        'page_builder_id',
        'locale',
        'navigation_name',
        'admin_title'
    ];
}
