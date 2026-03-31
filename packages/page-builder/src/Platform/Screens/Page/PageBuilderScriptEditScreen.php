<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Platform\Screens\Page;

use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Screen;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\History\Services\Events\EventHistoryService;
use Tech\History\Services\Events\UpdateEvent;
use Tech\Page\Builder\Platform\Layouts\Page\PageScripts\PageBuilderScriptTitleLayout;
use Tech\Page\Builder\Platform\Layouts\Page\PageScripts\PageBuilderScriptPageBuilderLayout;
use Tech\Page\Builder\Platform\Layouts\Page\PageScripts\PageBuilderScriptContentListener;
use Tech\Page\Builder\Model\PageBuilders\PageBuilderScript;
use Tech\Page\Builder\Repositories\Pages\PageBuilderScriptRepository;

final class PageBuilderScriptEditScreen extends Screen
{
    public ?PageBuilderScript $script = null;

    public function __construct(
        protected PageBuilderScriptRepository $pageBuilderScriptRepository,
    ) {
    }

    /**
     * @return PageBuilderScript[]
     */
    public function query(PageBuilderScript $pageScript): array
    {
        return [
            'script' => $pageScript,
        ];
    }

    /**
     * The name of the screen displayed in the header.
     */
    public function name(): string
    {
        return $this->script?->exists ? 'Редактирование' : 'Создание';
    }

    /**
     * The screen's action buttons.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [
            Button::make(__('Save'))
                ->type(Color::BASIC)
                ->icon('bs.check-circle')
                ->method('save')
        ];
    }

    public function layout(): iterable
    {
        return [
            Layout::block([
                PageBuilderScriptTitleLayout::class
            ]),

            Layout::block([
                PageBuilderScriptPageBuilderLayout::class
            ]),

            new PageBuilderScriptContentListener($this->script?->is_src ?? true),
        ];
    }

    public function save(PageBuilderScript $pageScript, Request $request)
    {
        return app(EventHistoryService::class)->send(
            new UpdateEvent(
                $this->pageBuilderScriptRepository,
                $pageScript->id,
                $request->user()->id
            ),
            function () use ($pageScript, $request) {
                $pageScript = $this->pageBuilderScriptRepository->save($pageScript, $request->get('script'));

                Toast::info(__('Данные успешно сохранены'));

                return redirect()->route('platform.systems.pages.scripts.edit', $pageScript);
            }
        );
    }
}
