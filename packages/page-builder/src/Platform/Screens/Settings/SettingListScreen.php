<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Platform\Screens\Settings;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Components\Cells\DateTimeSplit;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Modal;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\Auth\Platform\Services\PermissionService;
use Tech\MainKernel\Enums\Language;
use Tech\Page\Builder\Enums\SettingType;
use Tech\Page\Builder\Model\Settings\Setting;
use Tech\Page\Builder\Repositories\SettingRepository;
use Tech\Page\Builder\Services\Settings\Types\AbstractSettingType;

final class SettingListScreen extends Screen
{
    /** @var LengthAwarePaginator<Setting>|null */
    public ?LengthAwarePaginator $items = null;

    public function __construct(
        protected SettingRepository $repository,
        private PermissionService   $permissionService,
    ) {
    }

    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array<string, mixed>
     */
    public function query(): iterable
    {
        return [
            'items' => $this->repository->getPlatformPagination()
        ];
    }

    /**
     * The name of the screen displayed in the header.
     */
    public function name(): string
    {
        return 'Настройки';
    }

    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [
            ModalToggle::make('Добавить настройку')
                ->modalTitle('Добавить настройку')
                ->modal('modal')
                ->type(Color::PRIMARY)
                ->method('save')
                ->icon('bs.window')
                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value)),
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
            Layout::modal('modal', Layout::rows([
                Select::make('item.type')
                    ->title('Тип')
                    ->fromEnum(SettingType::class, 'name'),
                Input::make('item.code')
                    ->title(__('Код из символов'))
                    ->required(),
            ]))
                ->applyButton('Сохранить')
                ->withoutApplyButton(!Auth::user()?->hasAnyAccess([PermissionType::CONTENT_CREATE->value,PermissionType::CONTENT_UPDATE->value]))
                ->size(Modal::SIZE_XL)
                ->async('asyncGetData'),
            new class () extends Table {
                public $target = 'items';

                /**
                 * @return TD[]
                 */
                public function columns(): array
                {
                    $editTitle = Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value) ? __('Edit') : 'Просмотр';
                    $editIcon = Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value) ? 'bs.pencil' : 'bs.eye';

                    return [
                        TD::make(__('Actions'))
                            ->align(TD::ALIGN_CENTER)
                            ->width('100px')
                            ->render(static fn (Setting $item) => DropDown::make()
                                ->icon('bs.three-dots-vertical')
                                ->list([
                                    Link::make('Редактировать')
                                        ->name($editTitle)
                                        ->icon($editIcon)
                                        ->route('platform.systems.settings.edit', $item->getKey()),

                                    Button::make(__('Delete'))
                                        ->icon('bs.trash3')
                                        ->confirm(__('Вы уверены что хотите удалить?'))
                                        ->method('remove', [
                                            'item' => $item->getKey(),
                                        ])
                                        ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_DELETE->value)),
                                ])),

                        TD::make('code', __('Код'))
                            ->cantHide(),

                        ...array_map(
                            //todo: fix for attachments
                            static fn (Language $lang) => TD::make($lang->value, $lang->name())
                                ->render(static function (Setting $item) use ($lang) {
                                    $type = $item->type;
                                    /**
                                     * @var AbstractSettingType $handler
                                     * */
                                    $handler = app(SettingType::tryFrom($type)?->class());
                                    $handler->setSetting($item)
                                        ->setLocale($lang->value);
                                    return $handler->getPlatformValue();
                                })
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


    /**
     * @return array<string, mixed>
     */
    public function asyncGetData(Setting $item): array
    {
        $item->load('translations');
        $item->translations_group = $item->translations->keyBy('locale');
        return [
            'item' => $item
        ];
    }

    public function save(Request $request, Setting $item): ?RedirectResponse
    {
        $this->permissionService->saveContentPermissionCheck($item, $request);

        $itemData = $request->collect('item')->toArray();

        $res = $this->repository->saveFromPlatform($item, $itemData);
        if ($res->exists) {
            Toast::info(__('Данные успешно сохранены'));
            return redirect()->route('platform.systems.settings.edit', $res);
        }

        Toast::error(__('Данные не сохранены'));
        return null;
    }

    public function remove(string $item, Request $request): ?RedirectResponse
    {
        $res = $this->repository->delete($item);

        if ($res) {
            Toast::info('Удаление успешно');
            return null;
        }

        Toast::warning('Что-то пошло не так');
        return null;
    }
}
