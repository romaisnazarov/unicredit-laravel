<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Screens\UniversalCards;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Components\Cells\DateTimeSplit;
use Orchid\Screen\Layout;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout as LayoutFacade;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\Various\Content\Models\UniversalCards\UniversalCardSectionCategory;
use Tech\Various\Content\Platform\Filters\UniversalCardTypeFilter;
use Tech\Various\Content\Repositories\UniversalCards\UniversalCardCategoryRepository;
use ReflectionException;

class UniversalCardCategoryListScreen extends Screen
{
    public function __construct(
        protected UniversalCardCategoryRepository $repository
    ) {
    }

    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        return [
            'items' => $this->repository->platformPaginate(),
        ];
    }

    /**
     * The name of the screen displayed in the header.
     */
    public function name(): ?string
    {
        return 'Категории универсальных карточек';
    }

    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [
            Link::make(__('Add'))
                ->icon('bs.plus-circle')
                ->route('platform.systems.universal.card.create')
                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value)),
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return Layout[]|string[]
     *
     * @throws ReflectionException
     */
    public function layout(): iterable
    {
        return [
            LayoutFacade::block([
                LayoutFacade::selection([UniversalCardTypeFilter::class]),
            ]),

            LayoutFacade::table('items', [
                TD::make(__('Actions'))
                    ->align(TD::ALIGN_CENTER)
                    ->width('100px')
                    ->render(static fn (UniversalCardSectionCategory $item) => DropDown::make()
                        ->icon('bs.three-dots-vertical')
                        ->list([
                            Link::make('Редактировать')
                                ->name(Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value) ? __('Edit') : 'Просмотр')
                                ->route('platform.systems.universal.card.edit', $item->getKey())
                                ->icon(Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value) ? 'bs.pencil' : 'bs.eye'),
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

                TD::make('pages', 'Страница - Раздел')
                    ->width('300px')
                    ->render(fn (UniversalCardSectionCategory $category) => $this->getPagesForCategory($category)),

                TD::make('updated_at', __('Last edit'))
                    ->usingComponent(DateTimeSplit::class)
                    ->align(TD::ALIGN_RIGHT),
                TD::make('created_at', __('Created at'))
                    ->usingComponent(DateTimeSplit::class)
                    ->align(TD::ALIGN_RIGHT),
            ]),
        ];
    }

    private function getPagesForCategory(UniversalCardSectionCategory $category): string
    {
        if (!$category->relationLoaded('pageSectionBuilders')) {
            $category->load(
                'pageSectionBuilders.page.translation_or_default',
                'pageSectionBuilders.page.sectionType.translation_or_default'
            );
        }

        $pages = $category->pageSectionBuilders
            ->map(static fn ($section) => $section->page)
            ->filter()
            ->unique(static fn ($page) => $page->id)
            ->map(static function ($page) {
                $pageTitle = $page->translation_or_default?->admin_title
                    ?? $page->translation_or_default?->title
                    ?? 'Без названия';

                $sectionTypeTitle = $page->sectionType?->translation_or_default?->title
                    ?? null;

                if ($sectionTypeTitle) {
                    return $pageTitle.' - '.$sectionTypeTitle;
                }

                return $pageTitle;
            })
            ->filter()
            ->unique()
            ->values();

        if ($pages->isEmpty()) {
            return '——';
        }

        return $pages->join(',<br> ');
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
