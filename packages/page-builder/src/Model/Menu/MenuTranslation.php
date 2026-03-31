<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Model\Menu;

use Illuminate\Database\Eloquent\Model;
use Tech\MainKernel\Traits\Translatable;

/**
 * @mixin IdeHelperMenuTranslation
 */
final class MenuTranslation extends Model
{
    use Translatable;

    public $timestamps = false;

    protected $fillable = ['title', 'locale', 'menu_id'];
}
