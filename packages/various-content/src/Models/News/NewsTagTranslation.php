<?php

declare(strict_types=1);

namespace Tech\Various\Content\Models\News;

use Illuminate\Database\Eloquent\Model;
use Orchid\Screen\AsSource;
use Tech\MainKernel\Traits\Translatable;

/**
 * @mixin IdeHelperNewsTagTranslation
 */
final class NewsTagTranslation extends Model
{
    use AsSource;
    use Translatable;

    public $timestamps = false;

    /** @var list<string> */
    protected $fillable = [
        'title',
        'news_tag_id',
        'locale',
        'icon',
    ];
}
