<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Platform\Screens\Page;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Cell;
use Orchid\Screen\Components\Cells\Boolean;
use Orchid\Screen\Components\Cells\DateTimeSplit;
use Orchid\Screen\Layout;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Color;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\History\Services\Events\DeleteEvent;
use Tech\History\Services\Events\EventHistoryService;
use Tech\MainKernel\Jobs\Sitemap\UpdateSitemapFileJob;
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;
use Tech\Page\Builder\Repositories\Pages\PageBuilderRepository;

final class PageBuilderListScreen extends Screen
{
    public ?PageBuilder $parent = null;

    /** @var Collection<int, PageBuilder>|null */
    public ?Collection $items = null;
    public ?string $parentId = null;

    public function __construct(
        protected PageBuilderRepository $pageBuilderRepository
    ) {
    }

    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array<string, mixed>
     */
    public function query(?string $parentId = null): iterable
    {
        $this->parentId = $parentId;

        return [
            'parentId' => $parentId,
            'parent' => $parentId ? $this->pageBuilderRepository->findFirstById($parentId) : null,
            'items' => $this->pageBuilderRepository->getByParentId($parentId ?: null)
        ];
    }

    /**
     * The name of the screen displayed in the header.
     */
    public function name(): string
    {
        if ($this->parent?->translation_or_default === null) {
            return 'Все страницы';
        }

        return sprintf('Список страниц для "%s"', $this->parent->translation_or_default->admin_title_or_default);
    }

    /**
     * The screen's action buttons.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return array_filter([
            Link::make('Список всех js-скриптов')
                ->route('platform.systems.pages.scripts')
                ->icon('bs.code-slash'),
            Link::make('Дерево страниц')
                ->route('platform.systems.pages.tree'),
            $this->parentId > 0 ? Link::make('Вернуться')
                ->route('platform.systems.pages', [
                    'parentId' => null
                ])
                ->type(Color::DARK) : null,
            Link::make(__('Add'))
                ->icon('bs.plus-circle')
                ->route('platform.systems.pages.create', [
                    'parentId' => $this->parentId
                ])->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value)),

        ]);
    }

    /**
     * The screen's layout elements.
     *
     * @return Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
            new class () extends Table {
                protected $target = 'items';

                /**
                 * @return array<Cell>
                 */
                protected function columns(): iterable
                {
                    $editTitle = Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value) ? __('Edit') : __('Просмотр');
                    $editIcon = Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value) ? 'bs.pencil' : 'bs.eye';

                    return [
                        TD::make(__('Actions'))
                            ->align(TD::ALIGN_CENTER)
                            ->width('100px')
                            ->render(static fn (PageBuilder $page) => DropDown::make()
                                ->icon('bs.three-dots-vertical')
                                ->list([
                                    Link::make('Дочерние страницы')
                                        ->type(Color::WARNING)
                                        ->route('platform.systems.pages', [
                                            'parentId' => $page->id
                                        ]),
                                    Link::make(__('Edit'))
                                        ->name($editTitle)
                                        ->route('platform.systems.pages.main', ['page' => $page->id])
                                        ->icon($editIcon),
                                    Link::make(__('Секции'))
                                        ->route('platform.systems.pages.sections', ['page' => $page->id])
                                        ->icon('bs.list'),

                                    Button::make(__('Delete'))
                                        ->icon('bs.trash3')
                                        ->confirm(__('Вы уверены что хотите удалить?'))
                                        ->method('remove', [
                                            'id' => $page->id,
                                        ])
                                        ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_DELETE->value)),
                                ])),
                        TD::make('id', 'ID'),
                        TD::make('title', 'Заголовок')
                            ->style('white-space: normal; word-break: break-word; max-width: 500px;')
                            ->render(
                                static fn (PageBuilder $page) =>
                            Link::make($page->translation_or_default?->admin_title_or_default)
                                ->route('platform.systems.pages.main', [$page])
                            ),
                        TD::make('site_section_type_id', 'ID секции')->defaultHidden(),
                        TD::make('site_section_type_title', 'Заголовок раздела сайта')
                            ->render(static fn (PageBuilder $page) => Link::make(
                                $page->sectionType->translation_or_default?->title
                            )
                                ->route('platform.systems.site.section.types', [$page->sectionType])),
                        TD::make('active', __('Активность'))
                            ->usingComponent(Boolean::class, true: 'Активен', false: 'Не активен'),
                        TD::make('url_pattern', 'Url pattern'),
                        TD::make('created_at', __('Created'))
                            ->usingComponent(DateTimeSplit::class)
                            ->align(TD::ALIGN_RIGHT),

                        TD::make('updated_at', __('Last edit'))
                            ->usingComponent(DateTimeSplit::class)
                            ->align(TD::ALIGN_RIGHT),

                    ];
                }
            }
        ];
    }

    public function remove(string $id, Request $request): ?RedirectResponse
    {
        return app(EventHistoryService::class)->send(
            new DeleteEvent($this->pageBuilderRepository, $id, $request->user()->id),
            function (callable $cancel) use ($id) {
                $res = $this->pageBuilderRepository->delete($id);
                if ($res) {
                    $this->dispatch(new UpdateSitemapFileJob())->afterCommit();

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
