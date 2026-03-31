<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Screens\Offers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Layouts\Sortable;
use Orchid\Screen\Screen;
use Orchid\Screen\Sight;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\History\Services\Events\EventHistoryService;
use Tech\History\Services\Events\UpdateEvent;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Repositories\Pages\PageSectionBuilderRepository;
use Tech\Various\Content\Enums\OfferType;
use Tech\Various\Content\Models\Offers\Offer;
use Tech\Various\Content\Models\Offers\OfferCategory;
use Tech\Various\Content\Repositories\Offers\OfferCategoryRepository;
use Tech\Various\Content\Repositories\Offers\OfferRepository;
use Throwable;

final class OfferCategoryEditScreen extends Screen
{
    public ?OfferCategory $item = null;

    public ?Collection $offers = null;
    public ?string $sectionId = null;

    public ?PageSectionBuilder $pageSection = null;

    public function __construct(
        protected OfferCategoryRepository      $repository,
        protected OfferRepository              $offerRepository,
        protected PageSectionBuilderRepository $pageSectionRepository
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function query(?OfferCategory $item = null, ?string $section = null): iterable
    {
        return [
            'item' => $item->exists ? $this->repository->findForPlatformEdit($item->getKey()) : null,
            'offers' => $item->exists ? $this->offerRepository->getForPlatformByCategoryId($item->getKey()) : null,
            'sectionId' => $section,
            'pageSection' => $section ? $this->pageSectionRepository->findById($section) : null,
        ];
    }

    public function name(): string
    {
        return $this->item?->exists ? 'Редактирование' : 'Создание';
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
            ModalToggle::make('Создать предложение')
                ->modalTitle('Создать')
                ->modal('modal')
                ->type(Color::PRIMARY)
                ->method('saveOffer')
                ->icon('bs.window')
                ->canSee((bool)$this->item?->exists),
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
            Layout::modal('modal', Layout::rows([
                Input::make('offer.translation.title')
                    ->title(__('Название'))
                    ->required(),
                Select::make('offer.type')->fromEnum(OfferType::class, 'name')
            ]))
                ->applyButton('Сохранить')
                ->async('asyncGetData'),

            Layout::tabs([
                'Основное' => new class () extends Rows {
                    protected function fields(): iterable
                    {
                        return [
                            Input::make('item.translation.locale')
                                ->title(__('Locale'))
                                ->value(app()->getLocale())
                                ->readonly(),
                            Input::make('item.translation.title')
                                ->type('text')
                                ->max(255)
                                ->required()
                                ->title(__('Заголовок')),

                            Input::make('item.sort')
                                ->type('number')
                                ->title(__('Сортировка'))
                                ->value(500),

                            Switcher::make('item.active')
                                ->sendTrueOrFalse()
                                ->title(__('Активность'))
                                ->value(true),

                            Switcher::make('item.translation.data.buttons_is_links')
                                ->title('Отобразить кнопки как ссылки')
                                ->sendTrueOrFalse(),

                            Button::make(__('Save'))
                                ->type(Color::BASIC)
                                ->icon('bs.check-circle')
                                ->method('save')
                        ];
                    }
                },
                'Предложения' => new class () extends Sortable {
                    protected $target = 'offers';

                    protected function columns(): iterable
                    {
                        return [
                            Sight::make('translation_or_default.title')->render(static fn ($offer) => $offer->getAttribute('translation_or_default')->getAttribute('title')),
                            Sight::make('type')->render(static fn (Offer $offer) => OfferType::from((int)$offer->getAttribute('type'))->name()),

                            Sight::make('del')->render(static fn (Offer $offer) => Button::make('Удалить')->confirm('Вы точно хотите удалить запись?')->method('deleteOffer', [
                                'item' => $offer->getKey(),
                            ])),
                            Sight::make('edit')->render(fn (Offer $offer) => Link::make('Редактировать')->route('platform.systems.offer.edit', [
                                'item' => $offer->getKey(),
                                'section' => $this->query['sectionId']
                            ]))
                        ];
                    }
                }
            ])
        ];
    }

    public function asyncGetData(OfferCategory $item, Offer $offer): array
    {
        return [
            'item' => $item,
            'offer' => $offer
        ];
    }

    /**
     * @throws Throwable
     */
    public function saveOffer(Request $request, OfferCategory $item, Offer $offer): void
    {
        $offerData = $request->collect('offer')->except(['translation'])->toArray();
        $translationData = $request->collect('offer.translation')->toArray();

        $offer->offer_category()->associate($item);
        $this->offerRepository->saveFromPlatform($offer, $offerData, $translationData);
    }


    public function save(OfferCategory $item, Request $request): ?RedirectResponse
    {
        $itemData = $request->collect('item')->except(['translation'])->toArray();
        $translationData = $request->collect('item.translation')->toArray();

        if ($this->sectionId) {
            $itemData['page_section_builder_id'] = $this->sectionId;
        }

        return app(EventHistoryService::class)->send(
            new UpdateEvent(
                $this->repository,
                $item->getKey(),
                $request->user()->id
            ),
            function () use ($item, $itemData, $translationData) {
                $item = $this->repository->saveFromPlatform($item, $itemData, $translationData);
                if ($item->wasRecentlyCreated) {
                    Toast::info(__('Данные успешно сохранены'));
                    return redirect()->route('platform.systems.offer.category.edit', [
                        'item' => $item->getKey(),
                        'section' => $this->sectionId
                    ]);
                }

                Toast::info(__('Данные успешно сохранены'));

                return null;
            }
        );
    }

    public function deleteOffer(Offer $item): void
    {
        $res = $this->offerRepository->delete($item);
        if ($res) {
            Toast::info(__('Данные успешно сохранены'));
            return;
        }

        Toast::error(__('Данные не удалены!'));
    }
}
