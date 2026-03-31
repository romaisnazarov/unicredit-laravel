<?php

declare(strict_types=1);

namespace Tech\Monitor\Platform\Screens;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Cell;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Modal;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Color;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\Monitor\Enums\ServerCommandEnum;
use Tech\Monitor\Enums\ServerCommandStatusEnum;
use Tech\Monitor\Model\ServerCommand;
use Tech\Monitor\Repositories\ServerCommandRepository;
use Tech\Monitor\Services\ServerCommandService;
use Throwable;

class ServerCommandListScreen extends Screen
{
    public function __construct(
        protected ServerCommandRepository $repository,
        protected ServerCommandService    $service
    ) {
    }

    public function query(): iterable
    {
        return [
            'items' => $this->repository->platformPaginate()
        ];
    }

    public function name(): ?string
    {
        return 'Серверные команды';
    }

    public function commandBar(): array
    {
        return [
            ModalToggle::make('Выбор команды')
                ->modalTitle('Выбор команды')
                ->modal('modalRunCommand')
                ->type(Color::PRIMARY)
                ->method('runCommand')
                ->icon('bs.window')
                ->canSee(Auth::user()?->hasAccess(PermissionType::MONITORING->value)),
        ];
    }

    public function layout(): iterable
    {
        return [
            Layout::modal('modalRunCommand', Layout::rows([
                Select::make('item.slug')
                    ->title('Команда')
                    ->options(collect(ServerCommandEnum::cases())->mapWithKeys(static fn (ServerCommandEnum $item) => [
                        $item->value => $item->name()
                    ])),
                Select::make('item.dc')
                    ->title('Сервер')
                    ->required()
                    ->options(
                        array_combine(
                            config('app.dc_names'),
                            config('app.dc_names')
                        )
                    )
                    ->value(config('app.dc_names'))
                    ->multiple()
            ]))
                ->type(Modal::TYPE_RIGHT)
                ->applyButton('Запустить'),
            new class () extends Table {
                protected $target = 'items';

                /**
                 * @return array<Cell>
                 */
                protected function columns(): iterable
                {
                    return [
                        TD::make('name', __('Название')),
                        TD::make('dc', __('DC (DataCenter)')),
                        TD::make('status', __('Состояние'))
                            ->render(static fn (ServerCommand $command) => ServerCommandStatusEnum::tryFrom($command->getAttribute('status'))->name),
                        TD::make('output', __('Информация')),
                        TD::make('executed_at', __('Выполнено'))
                            ->render(static fn ($job) => $job->executed_at ? Carbon::parse($job->executed_at)->format('d.m.Y H:i') : null),
                        TD::make('created_at', __('Создано'))
                            ->render(static fn ($job) => Carbon::parse($job->created_at)->format('d.m.Y H:i')),
                    ];
                }
            }
        ];
    }

    /**
     * @throws Throwable
     */
    public function runCommand(Request $request): void
    {
        if (!$request->user()->hasAccess(PermissionType::MONITORING->value)) {
            Alert::error('У вас нет прав для выполнения этого действия');
        }

        $validated = $request->validate([
            'item.slug' => ['required', 'int'],
            'item.dc' => ['required', 'array'],
        ]);

        $checker = $this->service->checkQueueCommandFromPlatform($validated['item']);
        if (is_array($checker)) {
            $msg = [];
            foreach ($checker as $command) {
                $msg[] = sprintf(
                    'Команда "%s" для сервера "%s" уже в очереди',
                    ServerCommandEnum::tryFrom((int)$command['slug'])->name(),
                    $command['dc']
                ).PHP_EOL;
            }

            Toast::error(implode('. ', $msg));
            return;
        }

        if ($this->service->createFromPlatform($validated['item'])) {
            Toast::success('Команда добавлена в очередь');
            return;
        }

        Toast::error('Команда не создана');
    }
}
