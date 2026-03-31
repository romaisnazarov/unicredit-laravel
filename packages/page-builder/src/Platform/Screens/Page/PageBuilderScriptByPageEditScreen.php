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
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;
use Tech\Page\Builder\Model\PageBuilders\PageBuilderScript;
use Tech\Page\Builder\Platform\Layouts\Page\PageScripts\PageBuilderScriptContentListener;
use Tech\Page\Builder\Platform\Layouts\Page\PageScripts\PageBuilderScriptTitleLayout;
use Tech\Page\Builder\Repositories\Pages\PageBuilderScriptRepository;

class PageBuilderScriptByPageEditScreen extends Screen
{
    public ?PageBuilderScript $pageScript = null;
    public ?PageBuilder $page = null;

    public function __construct(
        protected PageBuilderScriptRepository $pageBuilderScriptRepository,
    ) {
    }

    /**
     * @return PageBuilderScript[]
     */
    public function query(PageBuilder $page, PageBuilderScript $pageScript): array
    {
        return [
            'script' => $pageScript,
            'page' => $page,
        ];
    }

    /**
     * The name of the screen displayed in the header.
     */
    public function name(): string
    {
        return $this->pageScript?->exists ? 'Редактирование' : 'Создание';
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

            new PageBuilderScriptContentListener($this->pageScript?->is_src ?? true),
        ];
    }

    public function save(PageBuilderScript $pageScript, PageBuilder $page, Request $request)
    {
        return app(EventHistoryService::class)->send(
            new UpdateEvent(
                $this->pageBuilderScriptRepository,
                $pageScript->id,
                $request->user()->id
            ),
            function () use ($pageScript, $page, $request) {
                $data = $request->get('script');
                $data['page_builder_id'] = $page->id;

                $this->pageBuilderScriptRepository->save($pageScript, $data);

                Toast::info(__('Данные успешно сохранены'));

                return redirect()->route('platform.systems.pages.main', [$page]);
            }
        );
    }
}
