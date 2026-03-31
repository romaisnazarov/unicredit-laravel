<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Screens\UniversalCards;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\CheckBox;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Layouts\Modal;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Layouts\Sortable;
use Orchid\Screen\Screen;
use Orchid\Screen\Sight;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\Auth\Platform\Services\PermissionService;
use Tech\Icons\Models\Icon;
use Tech\Icons\Orchid\Screens\Fields\IconSelect;
use Tech\MainKernel\Enums\BreakpointEnum;
use Tech\Various\Content\Models\UniversalCards\UniversalCard;
use Tech\Various\Content\Models\UniversalCards\UniversalCardSectionCategory;
use Tech\Various\Content\Models\UniversalCards\UniversalCardTranslation;
use Tech\Various\Content\Repositories\UniversalCards\UniversalCardCategoryRepository;
use Tech\Various\Content\Repositories\UniversalCards\UniversalCardRepository;

class UniversalCardCategoryEditScreen extends Screen
{
    public ?UniversalCardSectionCategory $item = null;

    public function __construct(
        protected UniversalCardCategoryRepository $repository,
        protected UniversalCardRepository         $cardRepository,
        private PermissionService                 $permissionService,
    ) {
    }

    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(UniversalCardSectionCategory $cardCategory): iterable
    {
        return [
            'item' => $cardCategory,
            'cards' => $cardCategory->exists ? $this->cardRepository->getForPlatformByCategoryId($cardCategory->getKey()) : null,
        ];
    }

    /**
     * The name of the screen displayed in the header.
     */
    public function name(): ?string
    {
        return $this->item->exists ? 'Редактирование' : 'Создание';
    }

    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [
            ModalToggle::make('Создать карточку')
                ->modalTitle('Создать')
                ->modal('modal')
                ->type(Color::PRIMARY)
                ->method('saveCard')
                ->icon('bs.window')
                ->canSee(
                    $this->item?->exists &&
                    $this->item?->exists ? Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value) :
                        Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value)
                ),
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
            Layout::modal('modal', Layout::rows([
                Input::make('card.translation.title')
                    ->title(__('Название')),
                TextArea::make('card.translation.description')
                    ->rows(10)
                    ->title(__('Описание')),
                Matrix::make('card.translation.description_list')
                    ->title('Описание в виде списка')
                    ->columns([
                        'Текст' => 'text'
                    ])
                    ->fields([
                        'text' => TextArea::make()->style('min-height: 120px; min-width: 100%;'),
                    ]),
                TextArea::make('card.translation.post_description')
                    ->title(__('Описание после списка'))
                    ->style('min-height: 120px; min-width: 100%;'),
                Switcher::make('card.active')
                    ->title('Активность')
                    ->sendTrueOrFalse(),
                IconSelect::make('card.icon')
                    ->fromModel(Icon::class, 'name', 'slug')
                    ->title('Иконка')
                    ->empty('Не выбрана'),
                Matrix::make('card.translation.buttons')
                    ->title('Кнопка')
                    ->maxRows(1)
                    ->columns([
                        'Название' => 'name',
                        'Ссылка' => 'link',
                        'Открыть в новой вкладке' => 'target_blank'
                    ])
                    ->fields([
                        'name' => Input::make(),
                        'link' => Input::make(),
                        'target_blank' => CheckBox::make()
                            ->sendTrueOrFalse()->value(false)
                    ]),

                Group::make([
                    Upload::make('card.translation.attachments')
                        ->groups(UniversalCardTranslation::pictureGroup(BreakpointEnum::XXL))
                        ->title(UniversalCardTranslation::picturesTitleByBreakpoint(BreakpointEnum::XXL))
                        ->maxFiles(1),

                    Upload::make('card.translation.attachments')
                        ->groups(UniversalCardTranslation::pictureGroup(BreakpointEnum::LG))
                        ->title(UniversalCardTranslation::picturesTitleByBreakpoint(BreakpointEnum::LG))
                        ->maxFiles(1),

                    Upload::make('card.translation.attachments')
                        ->groups(UniversalCardTranslation::pictureGroup(BreakpointEnum::XS))
                        ->title(UniversalCardTranslation::picturesTitleByBreakpoint(BreakpointEnum::XS))
                        ->maxFiles(1),
                ])->alignCenter(),

            ]))
                ->size(Modal::SIZE_LG)
                ->applyButton('Сохранить')
                ->withoutApplyButton(!Auth::user()?->hasAnyAccess([PermissionType::CONTENT_CREATE->value, PermissionType::CONTENT_UPDATE->value]))
                ->async('asyncGetData'),

            Layout::tabs([
                'Основное' => new class () extends Rows {
                    protected function fields(): iterable
                    {
                        return [
                            Input::make('item.title')
                                ->type('text')
                                ->max(255)
                                ->required()
                                ->title(__('Название')),

                            Button::make(__('Save'))
                                ->type(Color::BASIC)
                                ->icon('bs.check-circle')
                                ->method('save')
                                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value))
                        ];
                    }
                },
                'Карточки' => new class () extends Sortable {
                    protected $target = 'cards';
                    protected $template = 'main-kernel::platform.zaryad-sortable';

                    protected function columns(): iterable
                    {
                        return [
                            Sight::make('translation_or_default.title')->render(static fn ($card) => $card->getAttribute('translation_or_default')->getAttribute('title')),

                            Sight::make('del')
                                ->render(static fn (UniversalCard $card) => Button::make('Удалить')
                                    ->confirm('Вы точно хотите удалить запись?')
                                    ->method('deleteCard', [
                                        'card' => $card->getKey(),
                                    ]))
                                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_DELETE->value)),
                            Sight::make('edit')->render(fn (UniversalCard $card) => ModalToggle::make('Редактировать')
                                ->modalTitle('Редактирование')
                                ->modal('modal')
                                ->method('saveCard', [
                                    'item' => $this->query->get('item')->getKey(),
                                    'card' => $card->getKey()
                                ]))
                                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value)),
                        ];
                    }
                }
            ])
        ];
    }

    public function asyncGetData(UniversalCardSectionCategory $item, UniversalCard $card): array
    {
        if ($item->exists) {
            $card->load('translation');
        }

        return [
            'item' => !$item->exists ? $this->item : $item,
            'card' => $card,
        ];
    }

    public function saveCard(Request $request, UniversalCardSectionCategory $item, UniversalCard $card): void
    {
        $cardData = $request->collect('card')->except(['translation'])->toArray();
        $translationData = $request->collect('card.translation')->toArray();

        $card->category()->associate($this->item);

        $this->cardRepository->saveFromPlatform($card, $cardData, $translationData);
    }

    public function save(UniversalCardSectionCategory $cardCategory, Request $request): ?RedirectResponse
    {
        $this->permissionService->saveContentPermissionCheck($cardCategory, $request);

        $itemData = $request->collect('item')->toArray();

        $item = $this->repository->saveFromPlatform($cardCategory, $itemData);
        if ($item->wasRecentlyCreated) {
            Toast::info(__('Данные успешно сохранены'));
            return redirect()->route('platform.systems.universal.card.edit', $item->getKey());
        }

        Toast::info(__('Данные успешно сохранены'));

        return null;
    }

    public function deleteCard(string $card): void
    {
        $res = $this->cardRepository->delete($card);
        if ($res) {
            Toast::info(__('Данные успешно сохранены'));
            return;
        }

        Toast::error(__('Данные не удалены!'));
    }
}
