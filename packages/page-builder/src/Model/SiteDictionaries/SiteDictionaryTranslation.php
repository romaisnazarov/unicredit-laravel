<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Model\SiteDictionaries;

use Illuminate\Database\Eloquent\Model;
use Tech\MainKernel\Traits\Translatable;

/**
 * @mixin IdeHelperSiteDictionaryTranslation
 */
final class SiteDictionaryTranslation extends Model
{
    use Translatable;

    public $timestamps = false;

    protected $fillable = ['locale', 'text', 'site_dictionary_id'];
}
