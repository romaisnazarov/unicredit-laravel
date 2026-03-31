<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Information;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Orchid\Filters\Filterable;
use Orchid\Platform\Concerns\Sortable;
use Orchid\Screen\AsSource;

/**
 * @mixin IdeHelperInformationItemInformation
 */
class InformationItemInformation extends Model
{
    use AsSource;
    use Filterable;
    use Sortable;

    public $fillable = [
        'template',
        'information_item_id',
        'information_id',
        'sort'
    ];
    public $timestamps = false;
    public function getSortColumnName(): string
    {
        return 'sort';
    }

    public function information(): BelongsTo
    {
        return $this->belongsTo(Information::class);
    }
}
