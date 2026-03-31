<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Documents;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Orchid\Filters\Filterable;
use Orchid\Platform\Concerns\Sortable;
use Orchid\Screen\AsSource;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;

/**
 * @mixin IdeHelperPageSectionBuilderDocument
 */
final class PageSectionBuilderDocument extends Model
{
    use AsSource;
    use Filterable;
    use Sortable;

    public $timestamps = false;

    protected $fillable = [
        'page_section_builder_id',
        'document_id',
        'sort'
    ];

    public function getSortColumnName(): string
    {
        return 'sort';
    }

    public function page_section(): BelongsTo
    {
        return $this->belongsTo(PageSectionBuilder::class);
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }
}
