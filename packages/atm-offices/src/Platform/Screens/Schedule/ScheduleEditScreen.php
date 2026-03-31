<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Platform\Screens\Schedule;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;
use Orchid\Alert\Toast;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Layouts\Modal;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Tech\Atm\Office\Model\LocationSchedule;
use Tech\Atm\Office\Model\LocationScheduleItem;
use Tech\Atm\Office\Services\LocationScheduleItemService;
use Tech\Atm\Office\Services\LocationScheduleLabelService;
use Tech\Atm\Office\Services\LocationScheduleService;
use Tech\Atm\Office\Services\SegmentTimeService;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\Auth\Platform\Services\PermissionService;

class ScheduleEditScreen extends Screen
{
    public ?LocationSchedule $schedule = null;

    public function __construct(
        private readonly LocationScheduleService      $scheduleService,
        private readonly LocationScheduleItemService  $scheduleItemService,
        private readonly LocationScheduleLabelService $scheduleLabelService,
        private readonly SegmentTimeService           $segmentTimeService,
        private readonly Redirector                   $redirector,
        private readonly Toast                        $toast,
        private PermissionService                     $permissionService,
    ) {
    }

    public function query(LocationSchedule $schedule): iterable
    {
        return [
            'schedule' => $schedule,
            'schedule_items' => $schedule?->exists ? $this->scheduleItemService->getByScheduleId($schedule->getKey()) : null
        ];
    }

    public function name(): ?string
    {
        return $this->schedule?->exists ? __('Редактирование') : __('Создание');
    }

    public function commandBar(): iterable
    {
        return [
            ModalToggle::make('Добавить значение')
                ->type(Color::SUCCESS)
                ->icon('bs.window')
                ->modalTitle('Добавление значения')
                ->modal('scheduleItem')
                ->method('saveScheduleItem')
                ->canSee(
                    $this->schedule?->exists &&
                $this->schedule?->exists ? Auth::user()?->hasAccess(PermissionType::ATM_CREATE->value) :
                    Auth::user()?->hasAccess(PermissionType::ATM_UPDATE->value)
                ),
            Button::make(__('Save'))
                ->type(Color::SUCCESS)
                ->method('save')
                ->canSee(Auth::user()?->hasAccess(PermissionType::ATM_CREATE->value))
        ];
    }

    public function layout(): iterable
    {
        return [
            Layout::modal(
                'scheduleItem',
                Layout::rows([
                    Select::make('item.location_schedule_label_id')
                        ->title('Лейбл')
                        ->options($this->scheduleLabelService->getForSelectField())
                        ->required(),
                    Select::make('segment.day')
                        ->title('День недели')
                        ->options([
                            1 => 1,
                            2 => 2,
                            3 => 3,
                            4 => 4,
                            5 => 5,
                            6 => 6,
                            7 => 7
                        ])
                        ->required(),

                    Input::make('segment.start')
                        ->type('time')
                        ->title(__('Начальное время'))
                        ->required(),

                    Input::make('segment.end')
                        ->type('time')
                        ->title(__('Конечное время'))
                        ->required(),
                ]),
            )
                ->type(Modal::TYPE_RIGHT)
                ->applyButton('Сохранить')
                ->withoutApplyButton(!Auth::user()?->hasAnyAccess([PermissionType::ATM_CREATE->value,PermissionType::ATM_UPDATE->value]))
                ->async('asyncGetScheduleItem'),
            Layout::columns([
                Layout::blank([
                    Layout::rows([
                        Group::make([
                            TextArea::make('schedule.raw_schedule')
                                ->rows(12)
                                ->title('Текстовое расписание'),
                        ]),

                    ]),
                ]),
                Layout::table('schedule_items', [
                    TD::make(__('Actions'))
                        ->align(TD::ALIGN_CENTER)
                        ->width('100px')
                        ->render(static fn (LocationScheduleItem $model) => DropDown::make()
                            ->icon('bs.three-dots-vertical')
                            ->list([
                                Button::make(__('Delete'))
                                    ->icon('bs.trash3')
                                    ->confirm(__('Вы уверены что хотите удалить?'))
                                    ->method('removeScheduleItem', [
                                        'item' => $model,
                                    ]),
                            ]))
                        ->canSee(Auth::user()?->hasAccess(PermissionType::ATM_DELETE->value)),
                    TD::make('location_schedule_label.tod.name', 'Лейбл'),
                    TD::make('segment_time.day', 'День недели'),
                    TD::make('segment_time.start', 'Начало'),
                    TD::make('segment_time.end', 'Конец')
                ]),

            ])

        ];
    }

    public function save(Request $request, LocationSchedule $schedule): ?RedirectResponse
    {
        $this->permissionService->saveContentPermissionCheck($schedule, $request, 'atm');

        $request->validate([
            'schedule.raw_schedule' => 'string|required'
        ]);

        if ($this->scheduleService->saveFromPlatform($schedule->fill($request->get('schedule')))) {
            $this->toast->success('Успешное сохранение!');

            return $this->redirector->route('platform.systems.atm-office.schedule.edit', [
                'schedule' => $schedule->getKey()
            ]);
        }

        $this->toast->error('Ошибка сохранения!');
        return null;
    }

    public function asyncGetScheduleItem(LocationScheduleItem $item): array
    {
        return [
            'item' => $item
        ];
    }

    public function saveScheduleItem(Request $request): void
    {
        $data = $request->validate([
            'item.location_schedule_label_id' => ['uuid'],
            'segment.day' => ['required', 'integer', 'min:1', 'max:7'],
            'segment.start' => 'required',
            'segment.end' => 'required',
        ]);

        $segment = $this->segmentTimeService->getOrCreate(
            (int)$data['segment']['day'],
            $data['segment']['start'],
            $data['segment']['end']
        );

        $this->scheduleItemService->create(
            $this->schedule->getKey(),
            $request['item']['location_schedule_label_id'],
            $segment->getKey()
        );

        $this->toast->success('Успешное сохранение!');
    }

    public function removeScheduleItem(LocationScheduleItem $item): void
    {
        if ($this->scheduleItemService->deleteByModel($item)) {
            $this->toast->success('Запись удалена!');
            return;
        }

        $this->toast->error('Ошибка удаления!');
    }
}
