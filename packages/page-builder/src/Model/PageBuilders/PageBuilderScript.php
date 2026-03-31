<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Model\PageBuilders;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Orchid\Screen\AsSource;

/**
 * @property string $id
 * @property string $title
 * @property string|null $page_builder_id
 * @property bool $is_src
 * @property string|null $content
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read PageBuilder|null $page
 *
 * @method static Builder<static>|PageBuilderScript newModelQuery()
 * @method static Builder<static>|PageBuilderScript newQuery()
 * @method static Builder<static>|PageBuilderScript query()
 * @method static Builder<static>|PageBuilderScript whereContent($value)
 * @method static Builder<static>|PageBuilderScript whereCreatedAt($value)
 * @method static Builder<static>|PageBuilderScript whereId($value)
 * @method static Builder<static>|PageBuilderScript whereIsSrc($value)
 * @method static Builder<static>|PageBuilderScript wherePageBuilderId($value)
 * @method static Builder<static>|PageBuilderScript whereTitle($value)
 * @method static Builder<static>|PageBuilderScript whereUpdatedAt($value)
 *
 * @mixin \Eloquent
 * @mixin IdeHelperPageBuilderScript
 */
final class PageBuilderScript extends Model
{
    use AsSource;
    use HasUuids;

    protected $fillable = [
        'id',
        'title',
        'page_builder_id',
        'is_src',
        'content'
    ];

    /**
     * @return BelongsTo<PageBuilder, $this>
     */
    public function page(): BelongsTo
    {
        return $this->belongsTo(PageBuilder::class, 'page_builder_id');
    }
}
