<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Platform\Screens\SegmentsTime;

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\Atm\Office\Model\SegmentTime;
use Tech\Atm\Office\Services\SegmentTimeService;
use ReflectionException;
use Tech\Auth\Platform\Enums\PermissionType;

class SegmentTimeListScreen extends Screen
{
    public function __construct(
        protected SegmentTimeService $service,
        protected Toast              $toast
    ) {
    }

    public function name(): ?string
    {
        return __('Сегментны времени');
    }

    public function query(): iterable
    {
        return [
            'segments' => $this->service->platformPagination()
        ];
    }

    protected function commandBar(): iterable
    {
        return [
            ModalToggle::make(__('Добавить сегмент'))
                ->modalTitle('Добавление сегмента времени')
                ->modal('create')
                ->method('create')
                ->canSee(Auth::user()?->hasAccess(PermissionType::ATM_CREATE->value))
        ];
    }

    /**
     * @throws ReflectionException
     */
    public function layout(): iterable
    {
        return [
            Layout::modal(
                'create',
                Layout::rows([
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
                ->applyButton('Сохранить')
                ->withoutApplyButton(!Auth::user()?->hasAnyAccess([PermissionType::ATM_CREATE->value,PermissionType::ATM_UPDATE->value])),

            Layout::table('segments', [
                TD::make(__('Actions'))
                    ->align(TD::ALIGN_CENTER)
                    ->width('100px')
                    ->render(
                        static fn (SegmentTime $model) => DropDown::make()
                            ->icon('bs.three-dots-vertical')
                            ->list([
                                Button::make(__('Delete'))
                                    ->icon('bs.trash3')
                                    ->confirm(__('Вы уверены что хотите удалить?'))
                                    ->method('remove', [
                                        'value' => $model->getKey(),
                                    ]),
                            ])
                    )
                    ->canSee(Auth::user()?->hasAccess(PermissionType::ATM_DELETE->value)),

                TD::make('day', __('День недели'))->align(TD::ALIGN_RIGHT),
                TD::make('start', __('Начальное время'))->align(TD::ALIGN_RIGHT),
                TD::make('end', __('Конечное время'))->align(TD::ALIGN_RIGHT),


            ]),
        ];
    }

    public function create(Request $request)
    {
        $data = $request->validate([
            'segment.day' => ['required', 'integer', 'min:1', 'max:7'],
            'segment.start' => 'required',
            'segment.end' => 'required',
        ]);

        try {
            if ($this->service->createSegmentTime((int)$data['segment']['day'], $data['segment']['start'], $data['segment']['end'])) {
                $this->toast::success('Запись создана!');
                return null;
            }
        } catch (UniqueConstraintViolationException $_) {
            $this->toast::error('Такая запись уже существует!');

            return null;
        }


        $this->toast::error('Запись не создана!');
    }
}
