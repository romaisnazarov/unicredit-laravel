<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Information;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Orchid\Filters\Filterable;
use Orchid\Platform\Concerns\Sortable;
use Orchid\Screen\AsSource;
use Tech\Various\Content\Models\Documents\Document;

/**
 * @mixin IdeHelperInformationItemDocument
 */
class InformationItemDocument extends Model
{
    use AsSource;
    use Filterable;
    use Sortable;

    public $timestamps = false;
    protected $fillable = [
        'information_item_id',
        'document_id',
        'sort',

    ];
    public function getSortColumnName(): string
    {
        return 'sort';
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }
}
