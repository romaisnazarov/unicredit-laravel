<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Platform\Screens\WarningInfo;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Components\Cells\DateTimeSplit;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Layouts\Modal;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\Auth\Platform\Services\PermissionService;
use Tech\History\Services\Events\DeleteEvent;
use Tech\History\Services\Events\EventHistoryService;
use Tech\History\Services\Events\UpdateEvent;
use Tech\MainKernel\Enums\Language;
use Tech\Page\Builder\Model\WarningInfo\WarningInfo;
use Tech\Page\Builder\Repositories\Pages\SiteSectionTypeRepository;
use Tech\Page\Builder\Repositories\WarningInfoRepository;
use Tech\Page\Builder\Services\WarningInfoService;

final class WarningInfoListScreen extends Screen
{
    /** @var LengthAwarePaginator<WarningInfo>|null */
    public ?LengthAwarePaginator $items = null;

    public ?Collection $mapSiteSectionTypes = null;

    public function __construct(
        protected WarningInfoRepository     $repository,
        protected SiteSectionTypeRepository $siteSectionTypeRepository,
        protected WarningInfoService        $warningInfoService,
        private PermissionService           $permissionService,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function query(): iterable
    {
        $items = $this->repository->getPlatformPagination();

        $items->through(static function (WarningInfo $item): WarningInfo {
            $item->translations_group = $item->translations->keyBy('locale');
            return $item;
        });

        $siteSectionTypes = $this->siteSectionTypeRepository->getAll();

        return [
            'items' => $items,
            'mapSiteSectionTypes' => $siteSectionTypes->pluck('translation_or_default.title', 'id')
        ];
    }

    public function name(): string
    {
        return 'Уведомления сайта';
    }

    /**
     * @return array<string, mixed>
     */
    public function asyncGetData(WarningInfo $item): array
    {
        $item->load('translations');
        $item->translations_group = $item->translations->keyBy('locale');

        return [
            'item' => $item
        ];
    }

    /**
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [
            ModalToggle::make('Создать')
                ->modalTitle('Создать')
                ->modal('modal')
                ->type(Color::PRIMARY)
                ->method('save')
                ->icon('bs.window')
                ->canSee(Auth::user()?->hasAccess(PermissionType::WARNING_CREATE->value)),
        ];
    }

    /**
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
            Layout::modal('modal', Layout::rows([
                Switcher::make('item.active')
                    ->title('Активность')
                    ->sendTrueOrFalse()
                    ->canSee(Auth::user()?->hasAccess(PermissionType::WARNING_ACTIVE->value)),

                Select::make('item.locales')
                    ->title('Показывать для локализаций')
                    ->fromEnum(Language::class, 'name')
                    ->multiple(),

                Select::make('item.site_section_types')
                    ->options($this->mapSiteSectionTypes)
                    ->title('Показывать для типов пользователей')
                    ->multiple(),

                ...array_map(static fn (Language $lang) => Group::make([
                    Input::make('item.translations_group.'.$lang->value.'.text')
                        ->title(__(sprintf('Текст [%s]', $lang->value)))
                        ->required(),
                    Matrix::make('item.translations_group.'.$lang->value.'.button')
                        ->title(__(sprintf('Кнопка [%s]', $lang->value)))
                        ->columns([
                            'Название' => 'name',
                            'Ссылка' => 'link'
                        ])
                        ->maxRows(1)
                ]), Language::cases())

            ]))
                ->applyButton('Сохранить')
                ->withoutApplyButton(!Auth::user()?->hasAnyAccess([PermissionType::WARNING_CREATE->value,PermissionType::WARNING_UPDATE->value]))
                ->size(Modal::SIZE_XL)
                ->async('asyncGetData'),

            new class () extends Table {
                public $target = 'items';

                /**
                 * @return TD[]
                 */
                public function columns(): array
                {
                    $editTitle = Auth::user()?->hasAccess(PermissionType::WARNING_UPDATE->value) ? __('Edit') : 'Просмотр';
                    $editIcon = Auth::user()?->hasAccess(PermissionType::WARNING_UPDATE->value) ? 'bs.pencil' : 'bs.eye';

                    return [
                        TD::make(__('Actions'))
                            ->align(TD::ALIGN_CENTER)
                            ->width('100px')
                            ->render(static fn (WarningInfo $item) => DropDown::make()
                                ->icon('bs.three-dots-vertical')
                                ->list([
                                    ModalToggle::make(__('Edit'))
                                        ->name($editTitle)
                                        ->modalTitle($editTitle)
                                        ->modal('modal')
                                        ->icon($editIcon)
                                        ->method('save', [
                                            'item' => $item->id
                                        ]),

                                    Button::make(__('Delete'))
                                        ->icon('bs.trash3')
                                        ->confirm(__('Вы уверены что хотите удалить?'))
                                        ->method('remove', [
                                            'item' => $item->id,
                                        ])
                                        ->canSee(Auth::user()?->hasAccess(PermissionType::WARNING_DELETE->value)),
                                ])),

                        TD::make('id', __('ID')),

                        ...array_map(
                            static fn (Language $lang) => TD::make($lang->value, $lang->name())
                                ->render(
                                    static fn (WarningInfo $item) => $item->translations_group[$lang->value]['text'] ?? ''
                                )
                                ->cantHide(),
                            Language::cases()
                        ),

                        TD::make('updated_at', __('Last edit'))
                            ->usingComponent(DateTimeSplit::class)
                            ->align(TD::ALIGN_RIGHT),
                        TD::make('created_at', __('Created at'))
                            ->usingComponent(DateTimeSplit::class)
                            ->align(TD::ALIGN_RIGHT),
                    ];
                }
            }
        ];
    }

    // todo сделать политику для проверки пермишина/сделать универсальную проверку пермишена передавая тип(?)
    public function save(Request $request, WarningInfo $item): ?RedirectResponse
    {
        $this->permissionService->saveContentPermissionCheck($item, $request, 'warning');

        $itemData = $request->collect('item')->except(['translations', 'translations_group'])->toArray();
        $translationsMapData = $request->collect('item.translations_group')->toArray();

        return app(EventHistoryService::class)->send(
            new UpdateEvent(
                $this->repository,
                $item->id,
                $request->user()->id
            ),
            function () use ($item, $itemData, $translationsMapData) {
                $this->repository->saveFromPlatform($item, $itemData, $translationsMapData);
                $this->warningInfoService->resetCache();
                Toast::info(__('Данные успешно сохранены'));

                return null;
            }
        );
    }

    public function remove(string $item, Request $request): ?RedirectResponse
    {
        return app(EventHistoryService::class)->send(
            new DeleteEvent(
                $this->repository,
                $item,
                $request->user()->id
            ),
            function () use ($item) {
                $res = $this->repository->delete($item);

                if ($res) {
                    $this->warningInfoService->resetCache();
                    Toast::info('Удаление успешно');
                    return null;
                }

                Toast::warning('Что-то пошло не так');
            }
        );
    }
}
