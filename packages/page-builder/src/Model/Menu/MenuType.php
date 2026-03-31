<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Model\Menu;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;

/**
 * @mixin IdeHelperMenuType
 */
final class MenuType extends Model
{
    use AsSource;
    use Filterable;
    use HasUuids;

    protected $fillable = [
        'title',
        'active',
        'enable_icons',
        'enable_cnt_columns',
    ];

    protected $casts = [
        'enable_icons' => 'boolean',
        'enable_cnt_columns' => 'boolean'
    ];

    /**
     * @return HasMany<Menu, $this>
     */
    public function menu_items(): HasMany
    {
        return $this->hasMany(Menu::class, 'menu_type_id', 'id');
    }

    public function page_builders(): BelongsToMany
    {
        return $this->belongsToMany(
            PageSectionBuilder::class,
            'menu_type_page_section_builder',
            'menu_type_id',
            'page_section_builder_id'
        )
            ->withPivot('position')
            ->with(['page' => static function ($query): void {
                $query->with(['translations' => static function ($q): void {
                    $q->where('locale', 'ru');
                }]);
            }]);
    }
}
