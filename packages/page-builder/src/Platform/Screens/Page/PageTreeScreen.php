<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Platform\Screens\Page;

use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;

class PageTreeScreen extends Screen
{
    public function query(): iterable
    {
        return [];
    }

    public function name(): ?string
    {
        return 'Дерево страниц';
    }

    protected function commandBar(): iterable
    {
        return [
            Link::make(__('Add'))
                ->icon('bs.plus-circle')
                ->route('platform.systems.pages.create')
                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value)),
        ];
    }

    public function layout(): iterable
    {
        return [
            Layout::view('page-builder::components.page.tree', [
                'api_get_tree' => route('platform.systems.api.pages.tree'),
                'api_tree_move' => route('platform.systems.api.pages.tree.move'),
                'api_sorting' => route('platform.systems.sorting'),
                'model_sort' => PageBuilder::class,
            ])
        ];
    }

    public function permission(): ?iterable
    {
        return [
            'platform.systems.pages',
            PermissionType::CONTENT_LIST->value
        ];
    }
}
