<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Screens\Banners;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Sortable;
use Orchid\Screen\Screen;
use Orchid\Screen\Sight;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\MainKernel\Services\TextSanitizer;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Repositories\Pages\PageSectionBuilderRepository;
use Tech\Various\Content\Enums\Banners\BannerBigCardTemplate;
use Tech\Various\Content\Enums\Banners\BannerContainerTemplate;
use Tech\Various\Content\Enums\Banners\BannerListViewTemplate;
use Tech\Various\Content\Enums\Banners\BannerCardTemplate;
use Tech\Various\Content\Models\Banners\PageSectionBuilderBanner;
use Tech\Various\Content\Repositories\Banners\BannerRepository;
use Tech\Various\Content\Repositories\Banners\PageSectionBuilderBannerRepository;

final class PageSectionBuilderBannerListScreen extends Screen
{
    public ?string $sectionId = null;

    /** @var class-string|null */
    public ?string $templateEnum = null;
    public int $maxCount = 100;
    public ?Collection $items = null;
    public ?PageSectionBuilder $pageSection = null;

    public function __construct(
        protected BannerRepository                   $bannerRepository,
        protected PageSectionBuilderBannerRepository $sectionBuilderBannerRepository,
        protected PageSectionBuilderRepository $pageSectionRepository
    ) {
    }

    public function query(string $section, ?string $templateList = '', int $maxCount = 100): array
    {
        if (!empty($templateList)) {
            $templateEnum = match (BannerListViewTemplate::tryFrom($templateList)) {
                BannerListViewTemplate::BASE_CARDS => BannerCardTemplate::class,
                BannerListViewTemplate::BIG_CARDS => BannerBigCardTemplate::class,
                BannerListViewTemplate::TABS => BannerContainerTemplate::class,
                BannerListViewTemplate::TABS_TITLE => BannerContainerTemplate::class,
                default => null
            };
        }

        return [
            'maxCount' => $maxCount,
            'sectionId' => $section,
            'templateEnum' => $templateEnum ?? null,
            'items' => $this->sectionBuilderBannerRepository->getBySectionId($section),
            'pageSection' => $section ? $this->pageSectionRepository->findById($section) : null,
        ];
    }

    public function name(): ?string
    {
        return sprintf(
            '%s для "%s" страницы "%s"',
            __('Баннеры секции'),
            $this->pageSection->tod->title,
            $this->pageSection->page->tod->title
        );
    }

    public function commandBar(): array
    {
        return [
            Link::make('Вернуться в секцию')
                ->route('platform.systems.pages.sections.main', [
                    'page' => $this->pageSection->getAttribute('page')->getKey(),
                    'section' => $this->sectionId
                ]),
            Button::make(__('Обновить'))
                ->type(Color::BASIC)
                ->icon('bs.check-circle')
                ->method('update')
                ->canSee($this->templateEnum !== null)
        ];
    }

    public function layout(): iterable
    {
        $sortable = new class ($this->templateEnum, $this->maxCount) extends Sortable {
            protected $target = 'items';
            protected $title = 'Список баннеров';
            protected bool $showBlockHeaders = true;
            protected $template = 'main-kernel::platform.zaryad-sortable';

            public function __construct(
                private ?string $templateEnum = null,
                private ?int $maxCount = null,
            ) {
                $this->title .= $this->maxCount !== null ? " (до {$this->maxCount} элементов)" : '';
            }

            protected function columns(): iterable
            {
                return [
                    Sight::make('banner.tod.title', ''),
                    Sight::make('', 'Шаблон')->canSee($this->templateEnum !== null)
                        ->render(
                            fn (PageSectionBuilderBanner $bs) => Select::make('templates|'.$bs->id)
                                ->empty()
                                ->fromEnum($this->templateEnum, 'name')
                                ->value($bs->template)
                                ->horizontal()
                                ->class('sight-select')
                        ),
                    Sight::make('', '')
                        ->render(static fn (PageSectionBuilderBanner $bs) => Link::make(__('Edit'))
                            ->icon('bs.pencil')
                            ->route('platform.systems.banner.edit', [
                                'banner' => $bs->banner_id
                            ])),
                    Sight::make('', '')
                        ->render(static fn (PageSectionBuilderBanner $bs) => Button::make(__('Delete'))
                            ->icon('bs.trash3')
                            ->confirm(__('Вы уверены что хотите удалить?'))
                            ->method('remove', [
                                'id' => $bs->id,
                            ])),
                ];
            }
        };

        $optionsForAdd = $this->bannerRepository->getAll()
            ->pluck('translation_or_default.admin_title_or_default', 'id')
            ->except($this->items->pluck('banner_id'))
            ->map(static fn (string $value, string $key) => sprintf('%s (%s)', TextSanitizer::clean($value), $key));

        return [
            $sortable,
            Layout::columns([
                Layout::rows([
                    Select::make('banners')
                        ->title('Баннеры для добавления')
                        ->options($optionsForAdd)
                        ->maximumSelectionLength($this->maxCount - $this->items->count())
                        ->multiple()
                        ->value('Не выбраны'),
                    Button::make('Добавить элементы')
                        ->type(Color::BASIC)
                        ->icon('bs.check-circle')
                        ->method('add'),
                ]),

                Layout::rows([
                    Link::make('Создать баннер')
                        ->route('platform.systems.banner.create')
                        ->target('_blank')
                        ->icon('bs.pencil'),
                    Link::make('Список баннеров')
                        ->route('platform.systems.banner.list')
                        ->target('_blank')
                        ->icon('bs.list'),
                ]),

            ])->canSee($this->maxCount > $this->items->count())
        ];
    }

    public function remove(string $id): void
    {
        $res = $this->sectionBuilderBannerRepository->multiDelete([$id]);

        if ($res) {
            Toast::info('Удаление успешно');
            return;
        }

        Toast::error('Что-то пошло не так');
    }

    public function update(Request $request): void
    {
        $all = $request->all();
        foreach ($all as $key => $value) {
            if (str_starts_with($key, 'templates|')) {
                $id = explode('|', $key)[1];
                $template = $value;
                $this->sectionBuilderBannerRepository
                    ->model
                    ->where('id', $id)
                    ->update(compact('template'));
            }
        }

        Toast::info('Шаблоны успешно обновлены');
    }

    public function add(Request $request): void
    {
        if (empty($request->get('banners'))) {
            Toast::error('Баннеры не переданы');

            return;
        }

        $sectionBanners = [];
        foreach ($request->get('banners') as $k => $bannerId) {
            $sectionBanners[] = [
                'page_section_builder_id' => $this->sectionId,
                'banner_id' => $bannerId,
                'sort' => $k + 500,
            ];
        }

        $this->sectionBuilderBannerRepository->multiInsert($sectionBanners);

        Toast::info('Элементы добавлены!');
    }
}
