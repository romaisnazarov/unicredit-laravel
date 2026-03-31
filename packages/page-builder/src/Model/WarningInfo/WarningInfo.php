<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Model\WarningInfo;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;
use Tech\MainKernel\Traits\EntityFilterable;
use Tech\MainKernel\Traits\Translation;

/**
 * @mixin IdeHelperWarningInfo
 */
final class WarningInfo extends Model
{
    use AsSource;
    use EntityFilterable;
    use Filterable;
    use HasUuids;
    /** @use Translation<WarningInfoTranslation> */
    use Translation;

    protected $fillable = ['id', 'active', 'locales', 'site_section_types'];

    protected $casts = [
        'active' => 'boolean',
        'locales' => 'array',
        'site_section_types' => 'array',
    ];
}
