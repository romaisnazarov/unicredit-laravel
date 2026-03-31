<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Platform\Screens\Schedule;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Orchid\Alert\Toast;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Layouts\Modal;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Tech\Atm\Office\Model\LocationScheduleLabel;
use Tech\Atm\Office\Services\LocationScheduleLabelService;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\Auth\Platform\Services\PermissionService;
use Tech\MainKernel\Enums\Language;

class LabelListScreen extends Screen
{
    public ?LocationScheduleLabel $label = null;

    public function __construct(
        private readonly LocationScheduleLabelService $labelService,
        protected Toast                               $toast,
        private PermissionService                     $permissionService,
    ) {
    }

    public function query(): array
    {
        return [
            'labels' => $this->labelService->platformPagination()
        ];
    }

    public function name(): ?string
    {
        return 'Лейблы расписания';
    }

    protected function commandBar(): iterable
    {
        return [
            ModalToggle::make('Добавить')
                ->type(Color::SUCCESS)
                ->icon('bs.window')
                ->modalTitle('Добавление')
                ->modal('modal')
                ->method('save')
                ->canSee(Auth::user()?->hasAccess(PermissionType::ATM_CREATE->value)),
        ];
    }

    public function layout(): iterable
    {
        $editTitle = Auth::user()?->hasAccess(PermissionType::ATM_UPDATE->value) ? __('Edit') : 'Просмотр';
        $editIcon = Auth::user()?->hasAccess(PermissionType::ATM_UPDATE->value) ? 'bs.pencil' : 'bs.eye';

        return [
            Layout::modal(
                'modal',
                Layout::rows([
                    Group::make(
                        array_map(static fn (Language $lang) => Input::make('label.translations_group.'.$lang->value.'.name')
                            ->title(__($lang->name()))
                            ->required(), Language::cases())
                    )
                ]),
            )
                ->size(Modal::SIZE_XL)
                ->applyButton('Сохранить')
                ->withoutApplyButton(!Auth::user()?->hasAnyAccess([PermissionType::ATM_CREATE->value,PermissionType::ATM_UPDATE->value]))
                ->async('asyncGet'),
            Layout::table('labels', [
                TD::make(__('Actions'))
                    ->align(TD::ALIGN_CENTER)
                    ->width('100px')
                    ->render(static fn (LocationScheduleLabel $model) => DropDown::make()
                        ->icon('bs.three-dots-vertical')
                        ->list([
                            ModalToggle::make(__('Edit'))
                                ->name($editTitle)
                                ->modalTitle(__('Edit'))
                                ->modal('modal')
                                ->icon($editIcon)
                                ->method('save', [
                                    'label' => $model->getKey()
                                ]),

                            Button::make(__('Delete'))
                                ->icon('bs.trash3')
                                ->confirm(__('Вы уверены что хотите удалить?'))
                                ->method('remove', [
                                    'label' => $model->getKey(),
                                ])
                                ->canSee(Auth::user()?->hasAccess(PermissionType::ATM_DELETE->value)),
                        ])),
                ...array_map(static fn (Language $lang) => TD::make($lang->value.'.name', __($lang->name()))->render(static fn (LocationScheduleLabel $model) => $model->getTranslations()->keyBy('locale')->get($lang->value)->getAttribute('name')), Language::cases()),
            ]),
        ];
    }


    public function asyncGet(LocationScheduleLabel $label): array
    {
        $label->loadMissing('translations');
        $label->setAttribute('translations_group', $label->getTranslations()->keyBy('locale'));

        return [
            'label' => $label
        ];
    }

    public function save(Request $request, LocationScheduleLabel $label)
    {
        $this->permissionService->saveContentPermissionCheck($label, $request, 'atm');

        $request->validate([
            'label.translations_group.*.name' => 'required',
            'label.options' => 'array',
        ]);

        $translations = $request->collect('label.translations_group')->toArray();

        if ($this->labelService->saveWithTranslationGroup($label, [], $translations) === null) {
            $this->toast->error(__('Ошибка сохранения!'));
            return null;
        }

        $this->toast->success('Успешное сохранение!');
    }

    public function remove(LocationScheduleLabel $label): void
    {
        if ($this->labelService->deleteByModel($label)) {
            $this->toast->success('Запись удалена!');
            return;
        }

        $this->toast->error('Ошибка удаления!');
    }
}
