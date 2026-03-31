<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Platform\Screens\Page;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\History\Services\Events\DeleteEvent;
use Tech\History\Services\Events\EventHistoryService;
use Tech\Page\Builder\Platform\Layouts\Page\PageScripts\PageBuilderScriptsListLayout;
use Tech\Page\Builder\Repositories\Pages\PageBuilderScriptRepository;

final class PageBuilderScriptListScreen extends Screen
{
    public function __construct(
        protected PageBuilderScriptRepository $pageBuilderScriptRepository,
    ) {
    }

    public function query(): iterable
    {
        return [
            'scripts' => $this->pageBuilderScriptRepository->getPlatformPagination()
        ];
    }

    /**
     * The name of the screen displayed in the header.
     */
    public function name(): string
    {
        return 'Все скрипты';
    }

    /**
     * The screen's action buttons.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [
            Link::make(__('Add'))
                ->icon('bs.plus-circle')
                ->route('platform.systems.pages.scripts.create')
                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value)),
        ];
    }

    public function layout(): iterable
    {
        return [
            PageBuilderScriptsListLayout::class
        ];
    }

    public function remove(string $id, Request $request): ?RedirectResponse
    {
        return app(EventHistoryService::class)->send(
            new DeleteEvent($this->pageBuilderScriptRepository, $id, $request->user()->id),
            function (callable $cancel) use ($id) {
                $res = $this->pageBuilderScriptRepository->delete($id);
                if ($res) {
                    Toast::info('Удаление успешно');
                    return null;
                }

                Toast::error('Что-то пошло не так');
                $cancel();
                return null;
            }
        );
    }
}
