<?php

declare(strict_types=1);

namespace Tech\MainKernel\Platform\Screens;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Models\User;
use Tech\MainKernel\Repositories\ContentChangeRepository;
use Tech\Migrator\Services\CreatorMigrationFromDatabase;
use Tech\Various\Content\Models\ContentChange;

final class ContentMigrationScreen extends Screen
{
    public function __construct(
        private readonly CreatorMigrationFromDatabase $creatorService,
        private readonly ContentChangeRepository $contentChangeRepository
    ) {
    }

    public function name(): string
    {
        return 'Контент для миграций';
    }

    public function query(): array
    {
        $userId = null;
        if (!auth()->user()->hasAccess('platform.systems.roles')) {
            $userId = auth()->id();
        }

        return [
            'changes' => $this->contentChangeRepository->getPaginateChanges($userId),
        ];
    }

    public function commandBar(): array
    {
        return [
            Button::make('Создать миграции')
                ->icon('bs.arrow-right')
                ->method('createMigrations'),

            Button::make('Удалить обработанные')
                ->icon('bs.trash')
                ->confirm(__('Вы уверены что хотите удалить?'))
                ->method('clearProcessed')
                ->canSee(auth()->user()->hasAccess('platform.systems.roles'))
        ];
    }

    /**
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): array
    {
        return [
            Layout::rows([
                Input::make('migration_name')
                    ->title('Название миграции')
                    ->placeholder('edit-content')
                    ->help('Базовое имя для создаваемых миграций')
                    ->value('edit-content'),

                Select::make('user_id')
                    ->title('Фильтр по пользователю')
                    ->empty('Все пользователи')
                    ->fromModel(User::class, 'name')
                    ->value(auth()->id())
                    ->canSee(auth()->user()->hasAccess('platform.systems.roles')),
            ]),

            Layout::table('changes', [
                TD::make('user.name', 'Пользователь')
                    ->sort()
                    ->render(static fn (ContentChange $change) => $change->user ? $change->user->name : 'Неизвестно')
                    ->canSee(auth()->user()->hasAccess('platform.systems.roles')),

                TD::make('slug', 'Slug')
                    ->sort()
                    ->render(static fn (ContentChange $change) => $change->slug),

                TD::make('model_class', 'Модель')
                    ->render(static fn (ContentChange $change) => class_basename($change->model_class)),

                TD::make('model_id', 'ID')
                    ->render(static fn (ContentChange $change) => $change->model_id),

                TD::make('action', 'Действие')
                    ->sort()
                    ->render(fn (ContentChange $change) => $this->getActionLabel($change->action)),

                TD::make('created_at', 'Дата создания')
                    ->sort()
                    ->render(static fn (ContentChange $change) => $change->created_at->format('d.m.Y H:i')),

                TD::make('processed_at', 'Статус')
                    ->sort()
                    ->render(
                        static fn (ContentChange $change) => $change->processed_at
                        ? 'Обработано: '.$change->processed_at->format('d.m.Y H:i')
                        : 'Не обработано'
                    ),
            ]),
        ];
    }

    public function createMigrations(Request $request): ?RedirectResponse
    {
        $request->validate([
            'migration_name' => 'required|string',
            'user_id' => 'nullable|exists:users,id',
        ]);

        $userId = auth()->user()->hasAccess('platform.systems.roles')
            ? $request->get('user_id')
            : auth()->id();

        $result = $this->creatorService->createMigrations(
            $request->get('migration_name'),
            (int)$userId
        );

        if ($result['success']) {
            Toast::success($result['message']);
            return redirect()->back();
        } else {
            Toast::error($result['message']);
            return null;
        }
    }

    public function clearProcessed(): RedirectResponse
    {
        $this->contentChangeRepository->deleteProcessedChanges(auth()->id());

        Toast::success('Обработанные записи удалены');
        return redirect()->back();
    }

    private function getActionLabel(string $action): string
    {
        return match ($action) {
            'created' => 'Создание',
            'updated' => 'Обновление',
            'deleted' => 'Удаление',
            'insert' => 'Вставка',
            default => $action
        };
    }
}
