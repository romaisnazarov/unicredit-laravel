<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Screens\Faq;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Components\Cells\Boolean;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Layouts\Sortable;
use Orchid\Screen\Screen;
use Orchid\Screen\Sight;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\Auth\Platform\Services\PermissionService;
use Tech\Various\Content\Filters\FaqFilter;
use Tech\Various\Content\Models\Faq\Faq;
use Tech\Various\Content\Models\Faq\FaqGroup;
use Tech\Various\Content\Repositories\Faq\FaqGroupRepository;
use Tech\Various\Content\Repositories\Faq\FaqRepository;
use Throwable;

class FaqGroupEditScreen extends Screen
{
    public ?FaqGroup $item = null;

    public function __construct(
        protected FaqGroupRepository $repository,
        protected FaqRepository      $faqRepository,
        private PermissionService    $permissionService,
    ) {
    }

    public function query(FaqGroup $group): iterable
    {
        return [
            'item' => $group,
            'faq' => $group->exists ? $this->faqRepository->getByFilter(new FaqFilter([
                FaqFilter::FAQ_GROUP_ID => $group->getKey(),
            ])) : null
        ];
    }

    public function name(): ?string
    {
        return $this->item?->exists ? 'Редактирование' : 'Создание';
    }

    public function commandBar(): iterable
    {
        return [
            Button::make('Новый элемент')
                ->type(Color::INFO)
                ->method('pushFaq')
                ->icon('bs.window')
                ->canSee($this->item?->exists
                    ? Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value)
                    : Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value)),
            Button::make(__('Save'))
                ->type(Color::SUCCESS)
                ->icon('bs.check-circle')
                ->method('save', [
                    'item' => $this->item?->getKey(),
                ])
                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value))
        ];
    }

    public function layout(): iterable
    {
        return [
            Layout::split([
                [
                    new class () extends Rows {
                        protected function fields(): iterable
                        {
                            return [
                                Input::make('item.title')
                                    ->type('text')
                                    ->max(255)
                                    ->required()
                                    ->title(__('Название')),
                            ];
                        }
                    },
                ],
                new class () extends Sortable {
                    protected $target = 'faq';

                    protected function columns(): iterable
                    {
                        return [
                            Sight::make('tod.title'),

                            Sight::make('active')
                                ->usingComponent(Boolean::class, true: 'Активен', false: 'Не активен'),
                            Sight::make('del')->render(static fn (Faq $faq) => Button::make('Удалить')
                                ->confirm('Вы точно хотите удалить запись?')
                                ->icon('bs.trash3')
                                ->method('deleteFaq', [
                                    'faq' => $faq->getKey(),
                                ]))
                                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value)),

                            Sight::make('edit')->render(
                                static fn (Faq $faq) => Link::make('Редактировать')
                                    ->route('platform.systems.faq.edit', ['faq' => $faq->getKey()])
                                    ->icon('bs.pencil')
                            )->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value)),
                        ];
                    }
                }])];
    }

    public function save(Request $request, FaqGroup $item): ?RedirectResponse
    {
        $this->permissionService->saveContentPermissionCheck($item, $request);

        $itemData = $request->collect('item')->toArray();

        $item = $this->repository->saveFromPlatform($item, $itemData);

        if ($item->exists) {
            Toast::info(__('Данные успешно сохранены'));
        }

        if ($item->wasRecentlyCreated) {
            return redirect()->route('platform.systems.faq.group.edit', $item->getKey());
        }

        return null;
    }

    /**
     * @throws Throwable
     */
    public function pushFaq(Request $request): void
    {
        $model = app(Faq::class);
        $model->group()->associate($this->item);

        $this->faqRepository->saveFromPlatform($model, [
            'active' => false,
            'sort' => 20
        ]);
    }

    public function deleteFaq(string $faq): void
    {
        $res = $this->faqRepository->delete($faq);
        if ($res) {
            Toast::info('Элемент успешно удален');
            return;
        }

        Toast::error('Не удалось удалить элемент');
    }
}
