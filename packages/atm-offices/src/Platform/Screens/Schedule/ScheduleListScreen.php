<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Platform\Screens\Schedule;

use Illuminate\Support\Facades\Auth;
use Orchid\Alert\Toast;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout;
use Tech\Atm\Office\Enums\LocationType;
use Tech\Atm\Office\Model\LocationSchedule;
use Tech\Atm\Office\Services\LocationScheduleService;
use Tech\Auth\Platform\Enums\PermissionType;

class ScheduleListScreen extends Screen
{
    public function __construct(
        private readonly LocationScheduleService $service,
        private readonly Toast                   $toast,
    ) {
    }

    public function query(): iterable
    {
        return [
            'schedule' => $this->service->platformPagination()
        ];
    }

    public function name(): ?string
    {
        return 'Расписание работы';
    }

    public function commandBar(): iterable
    {
        return [
            /*  Link::make(__('Add'))
                ->icon('bs.plus-circle')
                ->route('platform.systems.atm-office.schedule.create'),*/
        ];
    }

    public function layout(): iterable
    {
        $editTitle = Auth::user()?->hasAccess(PermissionType::ATM_UPDATE->value) ? __('Edit') : 'Просмотр';
        $editIcon = Auth::user()?->hasAccess(PermissionType::ATM_UPDATE->value) ? 'bs.pencil' : 'bs.eye';

        return [
            Layout::table('schedule', [
                TD::make(__('Actions'))
                    ->align(TD::ALIGN_CENTER)
                    ->width('100px')
                    ->render(static fn (LocationSchedule $model) => DropDown::make()
                        ->icon('bs.three-dots-vertical')
                        ->list([
                            Link::make(__('Edit'))
                                ->name($editTitle)
                                ->icon($editIcon)
                                ->route('platform.systems.atm-office.schedule.edit', ['schedule' => $model->getKey()]),

                            Button::make(__('Delete'))
                                ->icon('bs.trash3')
                                ->confirm(__('Вы уверены что хотите удалить?'))
                                ->method('remove', [
                                    'schedule' => $model->getKey(),
                                ])
                                ->canSee(Auth::user()->hasAccess(PermissionType::ATM_DELETE->value)),
                        ])),
                TD::make('type', __('Тип'))
                    ->width(100)
                    ->render(static function (LocationSchedule $model) {
                        $rawSchedule = $model->raw_schedule;

                        return match (true) {
                            str_contains($rawSchedule, 'workHours.workHours') => LocationType::BRANCH->name,
                            str_contains($rawSchedule, 'workhours') => LocationType::ATM->name,
                            default => 'Неизвестно'
                        };
                    }),
                TD::make('raw_schedule', __('Сырое расписание')),
            ]),
        ];
    }

    public function remove(LocationSchedule $schedule): void
    {
        if ($this->service->deleteByModel($schedule)) {
            $this->toast->success('Запись удалена!');
            return;
        }

        $this->toast->error('Ошибка удаления!');
    }
}
