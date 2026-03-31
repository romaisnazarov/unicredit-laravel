<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Platform\Screens\Page;

use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Cell;
use Orchid\Screen\Components\Cells\Boolean;
use Orchid\Screen\Components\Cells\Number;
use Orchid\Screen\Fields\Label;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Sortable;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Screen;
use Orchid\Screen\Sight;
use Orchid\Screen\TD;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\Auth\Platform\Services\PermissionService;
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Repositories\Pages\PageBuilderRepository;
use Tech\Page\Builder\Repositories\Pages\PageSectionBuilderRepository;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Page\Builder\Services\Builder\Sections;
use Tech\Page\Builder\Services\PageSectionBuilderService;

final class PageSectionBuilderListScreen extends Screen
{
    public ?PageBuilder $page = null;

    public function __construct(
        protected PageBuilderRepository        $pageBuilderRepository,
        protected PageSectionBuilderRepository $sectionBuilderRepository,
        protected PageSectionBuilderService    $sectionBuilderService,
        private PermissionService              $permissionService,
    ) {
    }

    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array<string, mixed>
     */
    public function query(PageBuilder $page): iterable
    {
        $items = $this->sectionBuilderService
            ->getByPageIdWithThrough($page->id, $page->site_section_type_id, $page->parent_id, false);

        return [
            'page' => $page,
            'header' => $items->where('is_header', true),
            'footer' => $items->whereStrict('is_header', false),
            'sections' => $items->whereNull('is_header')
        ];
    }

    /**
     * The name of the screen displayed in the header.
     */
    public function name(): string
    {
        return 'Список секций';
    }

    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [
            Link::make('Просмотр страницы')
                ->canSee(!app()->isProduction() && Route::has($this->page?->route_name))
                ->when(!app()->isProduction() && Route::has($this->page?->route_name), function (Link $link): void {
                    $link->route($this->page->route_name, ['locale' => app()->getLocale()]);
                })
                ->target('_blank')
                ->icon('bs.window'),
            ModalToggle::make(__('Добавить секцию'))
                ->modalTitle(__('Добавить секцию'))
                ->type(Color::INFO)
                ->modal('createModal')
                ->method('createSection')
                ->icon('full-screen')
                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value)),
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     *
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function layout(): iterable
    {
        return [
            Layout::modal('createModal', Layout::rows([
                Select::make('section.type')
                    ->title('Секция')
                    ->options(
                        collect(array_map(
                            static fn ($section) => [
                                'name' => $section::name(),
                                'slug' => $section::slug()
                            ],
                            app(Sections::class)->get()
                        ))
                            ->sortBy('name')
                            ->pluck('name', 'slug')
                    )
            ]))
                ->applyButton('Сохранить')
                ->withoutApplyButton(!Auth::user()?->hasAnyAccess([PermissionType::CONTENT_CREATE->value,PermissionType::CONTENT_UPDATE->value])),
            new class () extends Table {
                protected $target = 'header';


                public function isSee(): bool
                {
                    return $this->query[$this->target]?->count() > 0;
                }

                /**
                 * @return array<Cell>
                 */
                protected function columns(): iterable
                {
                    $this->title('Header');

                    return [
                        TD::make('sort', 'Сортировка')
                            ->alignLeft()
                            ->width('50px')
                            ->usingComponent(Number::class),
                        TD::make()
                            ->alignLeft()
                            ->render(
                                static fn (PageSectionBuilder $section) => Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value) ?
                                        Link::make(
                                            'Редактировать'.($section->through === true ? ' (Сквозной)' : '')
                                        )
                                            ->route('platform.systems.pages.sections.main', [
                                                'page' => $section->page_builder_id, 'section' => $section
                                            ]) :
                                        Label::make($section->through === true ? ' (Сквозной)' : '')
                                            ->title($section->through === true ? ' (Сквозной)' : '')
                            ),
                        TD::make('active', __('Активность'))
                            ->alignRight()
                            ->usingComponent(Boolean::class, true: 'Активен', false: 'Не активен')
                            ->cantHide(),
                        TD::make('', '')
                            ->alignRight()
                            ->width('120px')
                            ->render(static fn (PageSectionBuilder $section) => Button::make(__('Delete'))
                                ->icon('bs.trash3')
                                ->canSee($section->through !== true)
                                ->confirm(__('Вы уверены что хотите удалить?'))
                                ->method('remove', [
                                    'id' => $section->id,
                                ]))->cantHide(),
                    ];
                }
            },
            new class ($this->page) extends Sortable {
                protected $target = 'sections';
                protected $template = 'main-kernel::platform.zaryad-sortable';
                protected ?PageBuilder $page = null;

                public function __construct(PageBuilder $page)
                {
                    $this->page = $page;
                }

                public function isSee(): bool
                {
                    return $this->query[$this->target]?->count() > 0;
                }

                public function failureSortMessage(): string
                {
                    if ($this->page->is_draft_version || !$this->page->copy_id) {
                        return __('Сортировка возможна только внутри версии страницы. Создайте версию страницы для изменения порядка секций');
                    }

                    return parent::failureSortMessage();
                }

                /**
                 * @return array<Cell>
                 */
                protected function columns(): iterable
                {
                    $this->title('Основные секции');

                    return [
                        Sight::make('title', 'Заголовок')
                            ->render(static function (PageSectionBuilder $section) {
                                $name = strip_tags($section->translation_or_default?->title ?? '')
                                    .($section->through === true ? ' (Сквозной)' : '');

                                return Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value) ?
                                    Link::make($name)
                                        ->route('platform.systems.pages.sections.main', ['page' => $section->page_builder_id, 'section' => $section]) :
                                    Label::make($name)
                                        ->title($name);
                            }),
                        Sight::make('type', 'Тип')
                            ->render(static function (PageSectionBuilder $section) {
                                $s = array_filter(app(Sections::class)->get(), static fn ($s) => $section->type === $s::slug());
                                $s = reset($s);
                                /**
                                 * @var AbstractView $s
                                 * */
                                return Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value) ?
                                    Link::make($s ? $s::name() : $section->type)
                                        ->route('platform.systems.pages.sections.main', ['page' => $section->page_builder_id, 'section' => $section]) :
                                    Label::make($s ? $s::name() : $section->type)->title($s ? $s::name() : $section->type);
                            }),
                        Sight::make('active', __('Активность'))
                            ->usingComponent(Boolean::class, true: 'Активен', false: 'Не активен'),
                        Sight::make('space', '')
                            ->render(
                                static fn (PageSectionBuilder $section) => Label::make('')
                                    ->value(' ')
                                    ->style('min-width: 100px')
                                    ->canSee($section->through === true)
                            ),
                        Sight::make('', '')
                            ->render(static fn (PageSectionBuilder $section) => Button::make(__('Delete'))
                                ->icon('bs.trash3')
                                ->confirm(__('Вы уверены что хотите удалить?'))
                                ->canSee($section->through !== true)
                                ->method('remove', [
                                    'id' => $section->id,
                                ]))
                            ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_DELETE->value)),
                    ];
                }
            },
            new class () extends Table {
                protected $target = 'footer';

                public function isSee(): bool
                {
                    return $this->query[$this->target]?->count() > 0;
                }

                /**
                 * @return array<Cell>
                 */
                protected function columns(): iterable
                {
                    $this->title('Footer');

                    return [
                        TD::make('sort', 'Сортировка')
                            ->alignLeft()
                            ->width('50px')
                            ->usingComponent(Number::class),
                        TD::make()
                            ->render(
                                static fn (PageSectionBuilder $section) => Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value) ?
                                        Link::make(
                                            'Редактировать'.($section->through === true ? ' (Сквозной)' : '')
                                        )
                                            ->route('platform.systems.pages.sections.main', [
                                                'page' => $section->page_builder_id, 'section' => $section
                                            ]) :
                                        Label::make($section->through === true ? ' (Сквозной)' : '')->title($section->through === true ? ' (Сквозной)' : '')
                            )->cantHide()
                            ->alignLeft(),
                        TD::make('active', __('Активность'))
                            ->usingComponent(Boolean::class, true: 'Активен', false: 'Не активен')
                            ->cantHide()
                            ->alignRight(),
                        TD::make('', '')
                            ->alignRight()
                            ->width('120px')
                            ->render(static fn (PageSectionBuilder $section) => Button::make(__('Delete'))
                                ->icon('bs.trash3')
                                ->confirm(__('Вы уверены что хотите удалить?'))
                                ->canSee($section->through !== true)
                                ->method('remove', [
                                    'id' => $section->id,
                                ]))->cantHide(),
                    ];
                }
            }
        ];
    }

    public function createSection(Request $request, PageBuilder $page): void
    {
        $this->permissionService->saveContentPermissionCheck($page, $request);

        try {
            $section = $request->collect('section')->toArray();

            $section['page_builder_id'] = $page->id;

            $this->sectionBuilderService->createFromPlatform($section);

            Toast::info('Данные сохранены');
        } catch (Exception $e) {
            Toast::error($e->getMessage());
        }
    }

    public function remove(string $id): RedirectResponse
    {
        $res = $this->sectionBuilderRepository->delete($id);

        if ($res instanceof RedirectResponse) {
            return $res;
        }

        if ($res) {
            //$this->pageBuilderRepository->resetAllCached();
            Toast::info('Удаление успешно');
        } else {
            Toast::error('Что-то пошло не так');
        }

        return redirect()->back();
    }
}
