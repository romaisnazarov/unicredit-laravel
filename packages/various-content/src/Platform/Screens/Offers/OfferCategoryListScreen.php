<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Screens\Offers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Cell;
use Orchid\Screen\Components\Cells\DateTimeSplit;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Toast;
use Tech\History\Services\Events\DeleteEvent;
use Tech\History\Services\Events\EventHistoryService;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Repositories\Pages\PageSectionBuilderRepository;
use Tech\Various\Content\Models\Offers\OfferCategory;
use Tech\Various\Content\Repositories\Offers\OfferCategoryRepository;

final class OfferCategoryListScreen extends Screen
{
    /** @var LengthAwarePaginator<OfferCategory>|null */
    public ?LengthAwarePaginator $items = null;
    public ?string $sectionId = null;

    public ?PageSectionBuilder $pageSection = null;

    public function __construct(
        protected OfferCategoryRepository      $repository,
        protected PageSectionBuilderRepository $pageSectionRepository
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function query(?string $section = null): iterable
    {
        return [
            'items' => $this->repository->platformPaginateBySectionId($section),
            'sectionId' => $section,
            'pageSection' => $section ? $this->pageSectionRepository->findById($section) : null,
        ];
    }

    /**
     * The name of the screen displayed in the header.
     */
    public function name(): string
    {
        return 'Категории предложений';
    }

    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return array_filter([
            $this->sectionId ?
                Link::make('Вернуться в секцию')
                    ->route('platform.systems.pages.sections.main', [
                        'page' => $this->pageSection->getAttribute('page')->getKey(),
                        'section' => $this->sectionId
                    ])
                : null,
            Link::make(__('Add'))
                ->icon('bs.plus-circle')
                ->route('platform.systems.offer.category.create', [
                    'section' => $this->sectionId
                ]),
        ]);
    }

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
            new class () extends Table {
                protected $target = 'items';

                /**
                 * @return array<Cell>
                 */
                protected function columns(): iterable
                {
                    return [
                        TD::make(__('Actions'))
                            ->align(TD::ALIGN_CENTER)
                            ->width('100px')
                            ->render(fn (OfferCategory $item) => DropDown::make()
                                ->icon('bs.three-dots-vertical')
                                ->list([

                                    Link::make(__('Edit'))
                                        ->route('platform.systems.offer.category.edit', [
                                            'item' => $item->getKey(),
                                            'section' => $this->query['sectionId']
                                        ])
                                        ->icon('bs.pencil'),

                                    Button::make(__('Delete'))
                                        ->icon('bs.trash3')
                                        ->confirm(__('Вы уверены что хотите удалить?'))
                                        ->method('remove', [
                                            'id' => $item->getAttribute('id'),
                                        ]),
                                ])),
                        TD::make('id', 'ID'),
                        TD::make('title', 'Заголовок')
                            ->render(static fn (OfferCategory $item) => Link::make($item->translation_or_default?->title)
                                ->route('platform.systems.offer.category.edit', [
                                    'item' => $item->id
                                ])),
                        TD::make(__('Активность'))->render(static fn (OfferCategory $item) => $item->active
                            ? '<i class="text-success">●</i> '.__('Активен')
                            : '<i class="text-danger">●</i>'.__('Не активен')),
                        TD::make('sort', 'Сортировка'),
                        TD::make('created_at', __('Created'))
                            ->usingComponent(DateTimeSplit::class)
                            ->align(TD::ALIGN_RIGHT),

                        TD::make('updated_at', __('Last edit'))
                            ->usingComponent(DateTimeSplit::class)
                            ->align(TD::ALIGN_RIGHT),

                    ];
                }
            }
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
