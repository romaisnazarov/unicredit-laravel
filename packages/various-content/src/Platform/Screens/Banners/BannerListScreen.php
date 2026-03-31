<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Screens\Banners;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Components\Cells\Boolean;
use Orchid\Screen\Components\Cells\DateTimeSplit;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout as LayoutFacade;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\History\Services\Events\DeleteEvent;
use Tech\History\Services\Events\EventHistoryService;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Various\Content\Models\Banners\Banner;
use Tech\Various\Content\Platform\Filters\BannerFilter;
use Tech\Various\Content\Repositories\Banners\BannerRepository;
use ReflectionException;

final class BannerListScreen extends Screen
{
    /** @var LengthAwarePaginator<Banner>|null */
    public ?LengthAwarePaginator $items = null;

    public function __construct(
        protected BannerRepository $repository
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function query(): iterable
    {
        return [
            'items' => $this->repository->platformPaginate()
        ];
    }

    /**
     * The name of the screen displayed in the header.
     */
    public function name(): string
    {
        $name = 'Список баннеров';

        if (!request()->get('section_id')) {
            return $name;
        }

        $section = PageSectionBuilder::query()
            ->where(
                'id',
                request()->get('section_id')
            )->first();

        if ($section === null) {
            return $name;
        }

        return 'Список баннеров для секции - '.$section->full_title;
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
                ->route('platform.systems.banner.create')
                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value)),
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     *
     * @throws ReflectionException
     */
    public function layout(): iterable
    {
        return [
            LayoutFacade::block([
                LayoutFacade::selection([BannerFilter::class]),
            ]),

            LayoutFacade::table('items', [
                TD::make(__('Actions'))
                    ->align(TD::ALIGN_CENTER)
                    ->width('100px')
                    ->render(static fn (Banner $item) => DropDown::make()
                        ->icon('bs.three-dots-vertical')
                        ->list([

                            Link::make(__('Edit'))
                                ->name(Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value) ? __('Edit') : 'Просмотр')
                                ->route('platform.systems.banner.edit', [
                                    'banner' => $item->id
                                ])
                                ->icon(Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value) ? 'bs.pencil' : 'bs.eye'),

                            Button::make(__('Delete'))
                                ->icon('bs.trash3')
                                ->confirm(__('Вы уверены что хотите удалить?'))
                                ->method('remove', [
                                    'id' => $item->id,
                                ])
                                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_DELETE->value)),
                        ])),
                TD::make('id', 'ID'),
                TD::make('title', 'Заголовок')
                    ->width('200px')
                    ->render(static fn (Banner $item) => Link::make($item->translation_or_default?->admin_title_or_default)
                        ->route('platform.systems.banner.edit', [
                            'banner' => $item->id
                        ])),
                TD::make('pages', 'Страница - Раздел')
                    ->width('200px')
                    ->render(fn (Banner $banner) => $this->getPagesForBanner($banner)),
                TD::make('active', __('Активность'))
                    ->usingComponent(Boolean::class, true: 'Активен', false: 'Не активен'),
                TD::make('sort', 'Сортировка')->width(100),
                TD::make('created_at', __('Created'))
                    ->usingComponent(DateTimeSplit::class)
                    ->align(TD::ALIGN_RIGHT),

                TD::make('updated_at', __('Last edit'))
                    ->usingComponent(DateTimeSplit::class)
                    ->align(TD::ALIGN_RIGHT),
            ]),
        ];
    }

    private function getPagesForBanner(Banner $banner): string
    {
        if (!$banner->relationLoaded('sections')) {
            $banner->load(
                'sections.page.translation_or_default',
                'sections.page.sectionType.translation_or_default'
            );
        }

        $pages = $banner->sections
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

    public function remove(string $id, Request $request): ?RedirectResponse
    {
        if (!$request->user()->hasAccess(PermissionType::CONTENT_DELETE->value)) {
            Alert::error('У вас нет прав для выполнения этого действия');
        }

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
