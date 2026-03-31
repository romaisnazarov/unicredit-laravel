<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Model\SiteDictionaries;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;
use Tech\MainKernel\Traits\Translation;

/**
 * @property Collection<SiteDictionaryTranslation>|mixed $translations_group
 * @mixin IdeHelperSiteDictionary
 */
final class SiteDictionary extends Model
{
    use AsSource;
    use Filterable;
    use HasUuids;
    /** @use Translation<SiteDictionaryTranslation> */
    use Translation;

    protected $fillable = ['code'];
}
