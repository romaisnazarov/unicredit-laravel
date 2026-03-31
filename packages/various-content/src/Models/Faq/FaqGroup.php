<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Faq;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;

/**
 * @mixin IdeHelperFaqGroup
 */
class FaqGroup extends Model
{
    use AsSource;
    use Filterable;
    use HasUuids;

    protected $fillable = [
        'id', 'title'
    ];
}
