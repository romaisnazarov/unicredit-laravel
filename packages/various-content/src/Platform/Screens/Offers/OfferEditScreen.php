<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Screens\Offers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Screen;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\History\Services\Events\EventHistoryService;
use Tech\History\Services\Events\UpdateEvent;
use Tech\MainKernel\Enums\BreakpointEnum;
use Tech\Various\Content\Enums\OfferType;
use Tech\Various\Content\Models\Offers\Offer;
use Tech\Various\Content\Models\Offers\OfferTranslation;
use Tech\Various\Content\Repositories\Offers\OfferRepository;

final class OfferEditScreen extends Screen
{
    public ?Offer $item = null;
    public ?string $sectionId = null;

    public function __construct(
        protected OfferRepository $repository
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function query(?Offer $item = null, ?string $section = null): iterable
    {
        return [
            'item' => $item ? $this->repository->findForPlatformEdit($item->getKey()) : null,
            'sectionId' => $section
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
        return [
            Link::make('Вернуться к списку предложенй')
                ->route('platform.systems.offer.category.edit', [
                    'item' => $this->item->getAttribute('offer_category_id'),
                    'section' => $this->sectionId
                ])
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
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

                            TextArea::make('item.translation.description')
                                ->type('text')
                                ->max(255)
                                ->title(__('Описание'))
                                ->required((int)$this->query['item']->getAttribute('type') === OfferType::WITHOUT_IMAGE->value),

                            Upload::make('item.translation.attachments')
                                ->groups(OfferTranslation::pictureGroup(BreakpointEnum::XXL))
                                ->title(OfferTranslation::picturesTitleByBreakpoint(BreakpointEnum::XXL))
                                ->maxFiles(1)
                                ->canSee((int)$this->query['item']->getAttribute('type') === OfferType::IMAGE->value),

                            Upload::make('item.translation.attachments')
                                ->groups(OfferTranslation::pictureGroup(BreakpointEnum::LG))
                                ->title(OfferTranslation::picturesTitleByBreakpoint(BreakpointEnum::LG))
                                ->maxFiles(1)
                                ->canSee((int)$this->query['item']->getAttribute('type') === OfferType::IMAGE->value),

                            Upload::make('item.translation.attachments')
                                ->groups(OfferTranslation::pictureGroup(BreakpointEnum::XS))
                                ->title(OfferTranslation::picturesTitleByBreakpoint(BreakpointEnum::XS))
                                ->maxFiles(1)
                                ->canSee((int)$this->query['item']->getAttribute('type') === OfferType::IMAGE->value),

                            Switcher::make('item.active')
                                ->sendTrueOrFalse()
                                ->title(__('Активность'))
                                ->value(true),

                            Matrix::make('item.translation.buttons')
                                ->title('Кнопки')
                                ->columns([
                                    'Название' => 'name',
                                    'Ссылка' => 'url'
                                ])->maxRows(2),

                            Button::make(__('Save'))
                                ->type(Color::BASIC)
                                ->icon('bs.check-circle')
                                ->method('save')
                        ];
                    }
                }
            ])
        ];
    }

    public function save(Offer $item, Request $request): ?RedirectResponse
    {
        $itemData = $request->collect('item')->except(['translation'])->toArray();
        $translationData = $request->collect('item.translation')->toArray();

        return app(EventHistoryService::class)->send(
            new UpdateEvent(
                $this->repository,
                $item->getAttribute('id'),
                $request->user()->id
            ),
            function () use ($item, $itemData, $translationData) {
                $item = $this->repository->saveFromPlatform($item, $itemData, $translationData);
                if ($item->wasRecentlyCreated) {
                    Toast::info(__('Данные успешно сохранены'));
                    return redirect()->route('platform.systems.offer.edit', [
                        'item' => $item->getAttribute('id'),
                        'section' => $this->sectionId
                    ]);
                }

                Toast::info(__('Данные успешно сохранены'));

                return null;
            }
        );
    }
}
