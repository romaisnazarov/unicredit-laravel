<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Screens\Coins;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Label;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Screen;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\History\Services\Events\EventHistoryService;
use Tech\History\Services\Events\UpdateEvent;
use Tech\MainKernel\Enums\BreakpointEnum;
use Tech\MainKernel\Enums\Language;
use Tech\MainKernel\Platform\Fields\EditorJs;
use Tech\MainKernel\Platform\Fields\Tools\DelimiterTool;
use Tech\MainKernel\Platform\Fields\Tools\HeaderTool;
use Tech\MainKernel\Platform\Fields\Tools\StrikethroughTool;
use Tech\MainKernel\Platform\Fields\Tools\SubscriptTool;
use Tech\MainKernel\Platform\Fields\Tools\SuperscriptTool;
use Tech\MainKernel\Platform\Fields\Tools\UnderlineTool;
use Tech\Various\Content\Models\Coins\Coin;
use Tech\Various\Content\Models\Coins\CoinTranslation;
use Tech\Various\Content\Repositories\Coins\CoinRepository;

final class CoinEditScreen extends Screen
{
    public ?Coin $item = null;

    public function __construct(
        protected CoinRepository $repository
    ) {
    }

    public function query(Coin $coin): iterable
    {
        $coin->load([
            'translations' => static fn ($query) => $query->with(['attachments']),
        ]);
        $coin->translations_group = $coin->translations->keyBy('locale');

        return [
            'item' => $coin
        ];
    }

    public function name(): string
    {
        return $this->item?->exists ? 'Редактирование' : 'Создание';
    }

    public function commandBar(): iterable
    {
        return [
            Button::make(__('Save'))
                ->type(Color::SUCCESS)
                ->icon('bs.check-circle')
                ->method('save')
                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value))
        ];
    }

    /**
     * @inheritDoc
     */
    public function layout(): iterable
    {
        return [
            Layout::rows([
                Input::make('item.sort')
                    ->type('number')
                    ->title('Сортировка')
                    ->value(500),
                Switcher::make('item.active')
                    ->title('Активность')
                    ->sendTrueOrFalse()
                    ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_ACTIVE->value)),
            ]),
            Layout::columns(
                array_map(static fn (Language $lang) => Layout::rows([
                    Label::make('')->title('Превью изображение'),
                    Group::make([
                        Upload::make('item.translations_group.'.$lang->value.'.attachments')
                            ->groups(CoinTranslation::pictureGroup(BreakpointEnum::XXL))
                            ->title(CoinTranslation::picturesTitleByBreakpoint(BreakpointEnum::XXL))
                            ->maxFiles(1),

                        Upload::make('item.translations_group.'.$lang->value.'.attachments')
                            ->groups(CoinTranslation::pictureGroup(BreakpointEnum::LG))
                            ->title(CoinTranslation::picturesTitleByBreakpoint(BreakpointEnum::LG))
                            ->maxFiles(1),

                        Upload::make('item.translations_group.'.$lang->value.'.attachments')
                            ->groups(CoinTranslation::pictureGroup(BreakpointEnum::XS))
                            ->title(CoinTranslation::picturesTitleByBreakpoint(BreakpointEnum::XS))
                            ->maxFiles(1),
                    ]),
                    Label::make('')->title('Детальное изображение'),
                    Group::make([
                        Upload::make('item.translations_group.'.$lang->value.'.attachments')
                            ->groups(CoinTranslation::detailPictureGroup(BreakpointEnum::XXL))
                            ->title(CoinTranslation::picturesTitleByBreakpoint(BreakpointEnum::XXL))
                            ->maxFiles(1),

                        Upload::make('item.translations_group.'.$lang->value.'.attachments')
                            ->groups(CoinTranslation::detailPictureGroup(BreakpointEnum::LG))
                            ->title(CoinTranslation::picturesTitleByBreakpoint(BreakpointEnum::LG))
                            ->maxFiles(1),

                        Upload::make('item.translations_group.'.$lang->value.'.attachments')
                            ->groups(CoinTranslation::detailPictureGroup(BreakpointEnum::XS))
                            ->title(CoinTranslation::picturesTitleByBreakpoint(BreakpointEnum::XS))
                            ->maxFiles(1),
                    ]),
                    Input::make('item.translations_group.'.$lang->value.'.title')
                        ->title(__(sprintf('Название [%s]', $lang->value))),
                    EditorJs::make('item.translations_group.'.$lang->value.'.content')
                        ->title('Редактор текста')
                        ->tools([
                            new HeaderTool(),
                            new UnderlineTool(),
                            new StrikethroughTool(),
                            new SubscriptTool(),
                            new SuperscriptTool(),
                            new DelimiterTool(),
                        ])
                ]), Language::cases()),
            )
        ];
    }

    public function save(Request $request, Coin $coin): ?RedirectResponse
    {
        $itemData = $request->collect('item')->except(['translations', 'translations_group'])->toArray();
        $translationsMapData = $request->collect('item.translations_group')->toArray();

        foreach ($translationsMapData as &$translation) {
            if ($translation['content'] === null) {
                $translation['content'] = '{}';
            }
        }


        return app(EventHistoryService::class)->send(
            new UpdateEvent(
                $this->repository,
                $coin->getKey(),
                $request->user()->id
            ),
            function () use ($coin, $itemData, $translationsMapData) {
                $this->repository->saveFromPlatform($coin, $itemData, $translationsMapData);
                if ($coin->wasRecentlyCreated) {
                    return redirect()->route('platform.systems.coin.edit', [
                        'coin' => $coin->getKey()
                    ]);
                }

                Toast::info(__('Данные успешно сохранены'));

                return null;
            }
        );
    }
}
