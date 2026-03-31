<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Platform\Screens\Page;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Components\Cells\DateTimeSplit;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\History\Services\Events\DeleteEvent;
use Tech\History\Services\Events\EventHistoryService;
use Tech\History\Services\Events\UpdateEvent;
use Tech\Page\Builder\Model\SiteSectionTypes\SiteSectionType;
use Tech\Page\Builder\Repositories\Pages\SiteSectionTypeRepository;

final class SiteSectionTypeListScreen extends Screen
{
    private ?string $sectionType = null;

    public function __construct(protected SiteSectionTypeRepository $repository)
    {
    }

    /**
     * @return array<string, mixed>
     */
    public function query(?string $sectionType = null): iterable
    {
        $this->sectionType = $sectionType;
        return [
            'items' => $this->repository->platformPaginate(),
            'sectionType' => $sectionType,
        ];
    }

    public function name(): string
    {
        return 'Разделы сайта';
    }

    /**
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [
            ModalToggle::make('Создать')
                ->modalTitle('Создать')
                ->modal('modal')
                ->type(Color::PRIMARY)
                ->method('save')
                ->icon('bs.window')
        ];
    }

    /**
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
            Layout::modal('modal', Layout::rows([
                Input::make('item.translation.locale')
                    ->title(__('Locale'))
                    ->value(app()->getLocale())
                    ->readonly(),

                Input::make('item.translation.title')
                    ->type('text')
                    ->max(255)
                    ->required()
                    ->title(__('Заголовок')),

                Input::make('item.code')
                    ->title(__('Код из символов'))
                    ->required(),

                Input::make('item.sort')
                    ->type('number')
                    ->title(__('Сортировка'))
                    ->value(500),

                Switcher::make('item.active')
                    ->sendTrueOrFalse()
                    ->title(__('Активность'))
                    ->value(true),
            ]))
                ->applyButton('Сохранить')
                ->async('asyncGetData'),

            new class ($this->sectionType) extends Table {
                public $target = 'items';

                public function __construct(private readonly ?string $sectionType = null)
                {
                }

                /**
                 * @return TD[]
                 */
                public function columns(): array
                {
                    return [
                        TD::make(__('Actions'))
                            ->align(TD::ALIGN_CENTER)
                            ->width('100px')
                            ->render(fn (SiteSectionType $item) => DropDown::make()
                                ->icon('bs.three-dots-vertical')
                                ->list([
                                    ModalToggle::make(__('Edit'))
                                        ->modalTitle(__('Edit'))
                                        ->modal('modal')
                                        ->method('save', [
                                            'item' => $item->id
                                        ])
                                        ->icon('bs.pencil')
                                        ->open($this->sectionType === $item->id),

                                    Button::make(__('Delete'))
                                        ->icon('bs.trash3')
                                        ->confirm(__('Вы уверены что хотите удалить?'))
                                        ->method('remove', [
                                            'item' => $item->id,
                                        ]),
                                ])),

                        TD::make('id', __('ID'))
                            ->cantHide(),

                        TD::make('translation_or_default.title', __('Заголовок'))
                            ->render(static fn (SiteSectionType $item) => $item->getAttribute('translation_or_default')->getAttribute('title'))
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

    /**
     * @return array<string, mixed>
     */
    public function asyncGetData(SiteSectionType $item): array
    {
        return [
            'item' => $item
        ];
    }

    public function save(Request $request, SiteSectionType $item): ?RedirectResponse
    {
        $itemData = $request->collect('item')->except(['translation'])->toArray();
        $translationData = $request->collect('item.translation')->toArray();

        return app(EventHistoryService::class)->send(
            new UpdateEvent(
                $this->repository,
                $item->id,
                $request->user()->id
            ),
            function () use ($item, $itemData, $translationData) {
                $this->repository->saveFromPlatform($item, $itemData, $translationData);

                Toast::info(__('Данные успешно сохранены'));

                return null;
            }
        );
    }

    public function remove(string $item, Request $request): ?RedirectResponse
    {
        return app(EventHistoryService::class)->send(
            new DeleteEvent(
                $this->repository,
                $item,
                $request->user()->id
            ),
            function () use ($item) {
                $res = $this->repository->delete($item);

                if ($res) {
                    Toast::info('Удаление успешно');
                    return null;
                }

                Toast::warning('Что-то пошло не так');
            }
        );
    }
}
