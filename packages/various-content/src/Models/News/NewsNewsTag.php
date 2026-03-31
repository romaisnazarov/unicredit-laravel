<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\News;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Orchid\Filters\Filterable;
use Orchid\Platform\Concerns\Sortable;
use Orchid\Screen\AsSource;

/**
 * @mixin IdeHelperNewsNewsTag
 */
final class NewsNewsTag extends Pivot
{
    use AsSource;
    use Filterable;
    use Sortable;

    public $table = 'news_tag';

    public $incrementing = true;

    public $timestamps = false;

    protected $fillable = [
        'news_id',
        'news_tag_id',
        'sort',
    ];

    public function getSortColumnName(): string
    {
        return 'sort';
    }
}
