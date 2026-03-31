<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Faq;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Orchid\Filters\Filterable;
use Orchid\Platform\Concerns\Sortable;
use Orchid\Screen\AsSource;
use Tech\MainKernel\Traits\EntityFilterable;
use Tech\MainKernel\Traits\Translation;
use Tech\Various\Content\Models\Documents\Document;

/**
 * @mixin IdeHelperFaq
 */
class Faq extends Model
{
    use AsSource;
    use EntityFilterable;
    use Filterable;
    use HasUuids;
    use Sortable;
    /** @use Translation<FaqTranslation> */
    use Translation;

    protected $fillable = [
        'id',
        'active',
        'sort',
        'faq_group_id'
    ];

    public function group(): BelongsTo
    {
        return $this->belongsTo(FaqGroup::class, 'faq_group_id');
    }

    public function getSortColumnName(): string
    {
        return 'sort';
    }

    public function documents(): BelongsToMany
    {
        return $this->belongsToMany(
            Document::class,
            'faq_documents',
            'faq_id',
            'document_id'
        )->withPivot('sort')->orderBy('sort');
    }
}
