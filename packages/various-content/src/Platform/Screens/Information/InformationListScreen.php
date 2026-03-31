<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Screens\Information;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Components\Cells\DateTimeSplit;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout as LayoutFacade;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\Auth\Platform\Services\PermissionService;
use Tech\Various\Content\Models\Information\Information;
use Tech\Various\Content\Platform\Filters\InformationFilter;
use Tech\Various\Content\Repositories\Information\InformationRepository;

class InformationListScreen extends Screen
{
    public function __construct(
        protected InformationRepository $repository,
        private PermissionService       $permissionService
    ) {
    }

    public function query(): iterable
    {
        return [
            'items' => $this->repository->platformPaginate(),
        ];
    }


    public function name(): ?string
    {
        return 'Список информационных секций';
    }


    public function commandBar(): iterable
    {
        return [
            Link::make(__('Add'))
                ->icon('bs.plus-circle')
                ->route('platform.systems.information.create')
                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value)),
        ];
    }


    public function layout(): iterable
    {
        return [
            LayoutFacade::block([
                LayoutFacade::selection([InformationFilter::class]),
            ]),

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
                            ->render(static fn (Information $item) => DropDown::make()
                                ->icon('bs.three-dots-vertical')
                                ->list([
                                    Link::make('Редактировать')
                                        ->name($editTitle)
                                        ->route('platform.systems.information.edit', $item->getKey())
                                        ->icon($editIcon),
                                    Button::make(__('Delete'))
                                        ->icon('bs.trash3')
                                        ->confirm(__('Вы уверены что хотите удалить?'))
                                        ->method('remove', [
                                            'item' => $item->getKey(),
                                        ])
                                        ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_DELETE->value)),
                                ])),

                        TD::make('id', __('ID'))
                            ->cantHide(),

                        TD::make('title', __('Title'))
                            ->cantHide(),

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

    public function remove(string $item): ?RedirectResponse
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
