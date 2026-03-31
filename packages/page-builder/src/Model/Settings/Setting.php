<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Model\Settings;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;
use Tech\MainKernel\Traits\Translation;

/**
 * @mixin IdeHelperSetting
 */
final class Setting extends Model
{
    use AsSource;
    use Filterable;
    use HasUuids;
    /** @use Translation<SettingTranslation> */
    use Translation;

    protected $fillable = ['id', 'code', 'type'];
}
