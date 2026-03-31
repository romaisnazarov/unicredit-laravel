<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Model\Menu;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use My\Module\Nestedset\NodeTrait;
use Orchid\Attachment\Attachable;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;
use Tech\Icons\Models\Icon;
use Tech\MainKernel\Traits\Translation;
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;

/**
 * @mixin IdeHelperMenu
 */
final class Menu extends Model
{
    use AsSource;
    use Attachable;
    use Filterable;
    use HasUuids;
    use NodeTrait;
    /** @use Translation<MenuTranslation> */
    use Translation;

    protected $fillable = [
        'id',
        'active',
        'sort',
        'url',
        'page_builder_id',
        'menu_type_id',
        'parent_id',
        'icon',
        'cnt_columns',
        'in_column',
        'is_bold',
        'is_link',
        'target_blank'
    ];

    public function item_icon(): HasOne
    {
        return $this->hasOne(Icon::class, 'slug', 'icon');
    }

    /**
     * @return BelongsTo<PageBuilder, $this>
     */
    public function pageBuilder(): BelongsTo
    {
        return $this->belongsTo(PageBuilder::class);
    }
}
