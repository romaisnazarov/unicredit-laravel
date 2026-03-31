<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Screens\Documents;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Components\Cells\Boolean;
use Orchid\Screen\Components\Cells\DateTimeSplit;
use Orchid\Support\Facades\Layout as LayoutFacade;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\History\Services\Events\DeleteEvent;
use Tech\History\Services\Events\EventHistoryService;
use Tech\Various\Content\Models\Documents\Document;
use Tech\Various\Content\Platform\Filters\DocumentFilter;
use Tech\Various\Content\Repositories\Documents\DocumentRepository;

final class DocumentListScreen extends Screen
{
    /** @var LengthAwarePaginator<Document>|null */
    public ?LengthAwarePaginator $items = null;

    public function __construct(
        protected DocumentRepository $repository,
    ) {
    }

    public function query(): iterable
    {
        return [
            'items' => $this->repository->platformPaginate()
        ];
    }

    public function name(): string
    {
        return 'Список документов';
    }

    public function commandBar(): iterable
    {
        return [
            Link::make(__('Add'))
                ->icon('bs.plus-circle')
                ->route('platform.systems.document.create')
                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value)),
        ];
    }

    public function layout(): iterable
    {
        return [
            LayoutFacade::block([
                LayoutFacade::selection([DocumentFilter::class]),
            ]),

            LayoutFacade::table('items', [
                TD::make(__('Actions'))
                    ->align(TD::ALIGN_CENTER)
                    ->width('100px')
                    ->render(static fn (Document $item) => DropDown::make()
                        ->icon('bs.three-dots-vertical')
                        ->list([

                            Link::make(__('Edit'))
                                ->name(Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value) ? __('Edit') : 'Просмотр')
                                ->route('platform.systems.document.edit', [
                                    'document' => $item->getKey()
                                ])
                                ->icon(Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value) ? 'bs.pencil' : 'bs.eye'),

                            Button::make(__('Delete'))
                                ->icon('bs.trash3')
                                ->confirm(__('Вы уверены что хотите удалить?'))
                                ->method('remove', [
                                    'id' => $item->getKey(),
                                ])
                                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_DELETE->value)),
                        ])),
                TD::make('id', 'ID'),
                TD::make('title', 'Заголовок')
                    ->render(
                        static fn (Document $item) => Link::make($item->translation_or_default?->admin_title_or_default)
                            ->route('platform.systems.document.edit', [
                                'document' => $item->getKey()
                            ])->style('max-width:600px; white-space: wrap;')
                    ),
                TD::make('active', __('Активность'))
                    ->usingComponent(Boolean::class, true: 'Активен', false: 'Не активен'),

                TD::make('created_at', __('Created'))
                    ->usingComponent(DateTimeSplit::class)
                    ->align(TD::ALIGN_RIGHT),

                TD::make('updated_at', __('Last edit'))
                    ->usingComponent(DateTimeSplit::class)
                    ->align(TD::ALIGN_RIGHT),
            ])
        ];
    }

    public function remove(string $id, Request $request): ?RedirectResponse
    {
        return app(EventHistoryService::class)->send(
            new DeleteEvent($this->repository, $id, $request->user()->id),
            function (callable $cancel) use ($id) {
                $res = $this->repository->delete($id);
                if ($res) {
                    Toast::info('Удаление успешно');
                    return null;
                }

                Toast::error('Что-то пошло не так');
                $cancel();
                return null;
            }
        );
    }
}
