<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Model\WarningInfo;

use Illuminate\Database\Eloquent\Model;
use Tech\MainKernel\Traits\Translatable;

/**
 * @mixin IdeHelperWarningInfoTranslation
 */
final class WarningInfoTranslation extends Model
{
    use Translatable;

    public $timestamps = false;

    protected $fillable = ['text', 'button', 'locale', 'warning_info_id'];

    protected $casts = [
        'button' => 'array'
    ];
}
