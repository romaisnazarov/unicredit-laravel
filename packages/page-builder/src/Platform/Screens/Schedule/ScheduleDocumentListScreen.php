<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Platform\Screens\Schedule;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Components\Cells\DateTimeSplit;
use Orchid\Screen\Fields\DateTimer;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Modal;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\Page\Builder\Enums\PublishScheduleStatus;
use Tech\Page\Builder\Model\PublishSchedule\PublishSchedule;
use Tech\Page\Builder\Repositories\PublishScheduleRepository;
use Tech\Page\Builder\Services\PublishScheduleService;
use Exception;

final class ScheduleDocumentListScreen extends Screen
{
    public function __construct(
        private PublishScheduleRepository $repository,
        private PublishScheduleService    $service,
    ) {
    }

    public function query(): iterable
    {
        return [
            'items' => $this->repository->getDocumentTypePlatformPagination()
        ];
    }

    public function name(): string
    {
        return 'Отложенные документы';
    }

    public function commandBar(): iterable
    {
        return [];
    }

    public function layout(): iterable
    {
        return [
            Layout::table('items', [
                TD::make('model.version_data.title', 'Название')
                    ->render(static fn (PublishSchedule $schedule) => Link::make($schedule->model?->getTitle())
                        ->route('platform.systems.document.edit', [$schedule->model]))
                    ->style('max-width: 200px'),
                TD::make('status', 'Статус')
                    ->render(static fn ($model) => PublishScheduleStatus::getTranslate($model->status))
                    ->filter(
                        Select::make()
                            ->options(PublishScheduleStatus::getTranslates())
                            ->empty()
                    ),
                TD::make('publish_date', 'Дата публикации')
                    ->usingComponent(DateTimeSplit::class),
                TD::make('start_date', 'Запланированная дата')
                    ->usingComponent(DateTimeSplit::class),
                TD::make('Действия')
                    ->render(static fn (PublishSchedule $publishSchedule) => Group::make([
                        ModalToggle::make('Запланировать дату')
                            ->modalTitle('Новая дата публикации')
                            ->modal('publishDateModal')
                            ->method('publishDateSave', ['publishSchedule' => $publishSchedule])
                            ->icon('bs.calendar-date')
                            ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value))
                            ->canSee($publishSchedule->status === PublishScheduleStatus::NOT_PUBLISHED->value),
                        Button::make('Опубликовать вручную')
                            ->type(Color::WARNING)
                            ->method('forcePublish', ['schedule' => $publishSchedule])
                            ->icon('bs.exclamation-triangle')
                            ->confirm('Вы уверены, что хотите опубликовать вручную?')
                            ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value))
                            ->canSee($publishSchedule->status === PublishScheduleStatus::NOT_PUBLISHED->value)
                    ])->autoWidth()),
            ]),

            Layout::modal('publishDateModal', Layout::rows([
                DateTimer::make('model.start_date')
                    ->title('Дата публикации')
                    ->format('d-m-Y H:i')
                    ->format24hr()
                    ->enableTime()
                    ->allowInput(false)
                    ->placeholder('Укажите дату публикации')
                    ->help('Устанавливать время кратное 5 минутам')
                    ->required(),
            ]))
                ->size(Modal::SIZE_LG)
                ->applyButton('Сохранить дату'),
        ];
    }

    public function publishDateSave(Request $request, PublishSchedule $publishSchedule): void
    {
        $publishScheduleData = $request->collect('model')->toArray();
        $publishScheduleData['start_date'] = Carbon::parse($publishScheduleData['start_date'])->format('Y-m-d H:i:s');

        try {
            $publishSchedule->update($publishScheduleData);

            Toast::info('Дата обновлена');
        } catch (Exception $exception) {
        }
    }

    public function forcePublish(PublishSchedule $schedule)
    {
        $this->service->forcePublishDocument($schedule);

        Toast::info('Ручная публикация выполнена');

        return redirect()->route('platform.systems.schedule.documents');
    }
}
