<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\Cards;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Orchid\Attachment\Attachable;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;
use Tech\MainKernel\Traits\Translation;
use Tech\Various\Content\Models\Banners\BannerTranslation;

/**
 * @mixin IdeHelperCard
 */
final class Card extends Model
{
    use AsSource;
    use Attachable;
    use Filterable;
    use HasUuids;
    /** @use Translation<BannerTranslation> */
    use Translation;

    /** @var list<string> */
    protected $fillable = [
        'id',
        'active',
        'sort',
        'page_section_builder_id',
    ];
}
