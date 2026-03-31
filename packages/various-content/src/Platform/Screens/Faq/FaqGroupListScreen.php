<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Screens\Faq;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Components\Cells\DateTimeSplit;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\Various\Content\Models\Faq\FaqGroup;
use Tech\Various\Content\Repositories\Faq\FaqGroupRepository;

class FaqGroupListScreen extends Screen
{
    public function __construct(
        protected readonly FaqGroupRepository $repository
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
        return 'Группы вопросов (Аккордеоны)';
    }

    public function commandBar(): iterable
    {
        return [
            Link::make(__('Add'))
                ->icon('bs.plus-circle')
                ->route('platform.systems.faq.group.create')
                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value)),
        ];
    }

    public function layout(): iterable
    {
        return [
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
                            ->render(static fn (FaqGroup $item) => DropDown::make()
                                ->icon('bs.three-dots-vertical')
                                ->list([
                                    Link::make('Редактировать')
                                        ->name($editTitle)
                                        ->route('platform.systems.faq.group.edit', $item->getKey())
                                        ->icon($editIcon),
                                    Button::make(__('Delete'))
                                        ->icon('bs.trash3')
                                        ->confirm(__('Вы уверены что хотите удалить?'))
                                        ->method('remove', [
                                            'item' => $item->getKey(),
                                        ])
                                        ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value)),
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
