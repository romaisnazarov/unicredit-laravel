<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Platform\Layouts\Page\PageScripts;

use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;
use Tech\Page\Builder\Model\PageBuilders\PageBuilderScript;

class PageBuilderScriptsListLayout extends Table
{
    public ?PageBuilder $page = null;

    public function __construct(PageBuilder $page = null)
    {
        $this->page = $page;
    }

    protected $target = 'scripts';

    public function columns(): array
    {
        $page = $this->page;
        return [
            TD::make(__('Actions'))
                ->align(TD::ALIGN_CENTER)
                ->width('100px')
                ->render(static fn (PageBuilderScript $pageScript) => DropDown::make()
                    ->icon('bs.three-dots-vertical')
                    ->list([
                        $page?->exists ?
                            Link::make(__('Edit'))
                                ->route('platform.systems.pages.page_scripts.edit', [$page, $pageScript])
                                ->icon('bs.pencil') :
                            Link::make(__('Edit'))
                                ->route('platform.systems.pages.scripts.edit', $pageScript)
                                ->icon('bs.pencil'),
                        Button::make(__('Delete'))
                            ->icon('bs.trash3')
                            ->confirm(__('Вы уверены что хотите удалить?'))
                            ->method('remove', [
                                'id' => $pageScript->id,
                            ])
                            ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_DELETE->value)),
                    ])),
            TD::make('id', 'ID'),
            TD::make('title', 'Название'),
            TD::make('title_page', 'Страница')
                ->render(static fn (PageBuilderScript $pageBuilderScript) => $pageBuilderScript->page?->getTitle() ?? 'Глобальный скрипт')
                ->canSee(!$page?->exists),
        ];
    }
}
