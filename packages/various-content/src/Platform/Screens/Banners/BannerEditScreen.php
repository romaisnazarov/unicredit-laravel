<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Screens\Banners;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Screen;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\Auth\Platform\Services\PermissionService;
use Tech\History\Services\Events\EventHistoryService;
use Tech\History\Services\Events\UpdateEvent;
use Tech\MainKernel\Enums\BreakpointEnum;
use Tech\Page\Builder\Model\Settings\Setting;
use Tech\Page\Builder\Services\Settings\Types\AttachmentSettingType;
use Tech\Various\Content\Models\Banners\Banner;
use Tech\Various\Content\Models\Banners\BannerTranslation;
use Tech\Various\Content\Repositories\Banners\BannerRepository;

final class BannerEditScreen extends Screen
{
    public ?Banner $item = null;

    public function __construct(
        protected BannerRepository $repository,
        private PermissionService  $permissionService,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function query(Banner $banner = null): iterable
    {
        return [
            'item' => $banner ? $this->repository->findForPlatformEdit($banner) : null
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
        return [];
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
                'Основные' => new class () extends Rows {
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
                            Input::make('item.translation.admin_title')
                                ->type('text')
                                ->max(255)
                                ->title(__('Заголовок в админ панели')),

                            Input::make('item.sort')
                                ->type('number')
                                ->title(__('Сортировка'))
                                ->value(500),

                            Switcher::make('item.active')
                                ->sendTrueOrFalse()
                                ->title(__('Активность'))
                                ->value(true)
                                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_ACTIVE->value)),

                            TextArea::make('item.translation.description')
                                ->rows(8)
                                ->title(__('Описание'))
                                ->hr(),

                            Switcher::make('item.translation.description_position_top')
                                ->sendTrueOrFalse()
                                ->title('Прижать описание к заголовку'),

                            $this->getButtonLinkInputs(),
                            $this->getUploadFieldsGroup(),

                            Button::make(__('Save'))
                                ->type(Color::BASIC)
                                ->icon('bs.check-circle')
                                ->method('save')
                                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value))
                        ];
                    }

                    private function getButtonLinkInputs(): Group
                    {
                        return Group::make([
                            Input::make('item.translation.button_caption')
                                ->title(__('Текст кнопки'))->hr(),

                            Input::make('item.translation.button_link')
                                ->title(__('Ссылка кнопки'))->hr(),

                            Switcher::make('item.translation.button_target_blank')
                                ->sendTrueOrFalse()
                                ->title(__('Открыть в новой вкладке'))
                                ->hr(),
                        ])->autoWidth();
                    }

                    private function getUploadFieldsGroup(): Group
                    {
                        return Group::make([
                            $this->createUploadField(BreakpointEnum::XXL)->hr(),
                            $this->createUploadField(BreakpointEnum::LG)->hr(),
                            $this->createUploadField(BreakpointEnum::XS)->hr(),
                        ])->widthColumns('repeat(3, 1fr)');
                    }

                    private function createUploadField(BreakpointEnum $breakpoint): Upload
                    {
                        return Upload::make('item.translation.attachments')
                            ->groups(BannerTranslation::pictureGroup($breakpoint))
                            ->title(BannerTranslation::picturesTitleByBreakpoint($breakpoint))
                            ->maxFiles(1);
                    }
                },
                'Дополнительные' => new class () extends Rows {
                    protected function fields(): iterable
                    {
                        return [
                            TextArea::make('item.translation.footnote_description')
                                ->rows(10)
                                ->title(__('Сноска - текст')),

                            Input::make('item.translation.tab_title')
                                ->max(255)
                                ->title(__('Заголовок таба'))
                                ->help('Используется в шаблонах где таб это баннер'),

                            Select::make('item.setting_icon_id')
                                ->fromQuery(
                                    Setting::query()->where('type', AttachmentSettingType::type()),
                                    'code'
                                )
                                ->empty()
                                ->title(__('Qr/Логотип/Иконка'))
                                ->help('Используется как доп. изображение на баннере. Добавляется в настройках. Не используется если шаблон карточки баннера в секции - Приложение'),

                            Matrix::make('item.translation.data.description_bullets')
                                ->columns([
                                    'Текст' => 'text',
                                ])
                                ->maxRows(7)
                                ->title('Буллеты')
                                ->help('Будут отображаться после описания'),

                            Matrix::make('item.translation.bullets')
                                ->columns([
                                    'Заголовок' => 'title',
                                    'Текст' => 'description',
                                    'Текст кнопки' => 'button_caption',
                                    'Ссылка кнопки' => 'button_link',
                                ])
                                ->maxRows(7)
                                ->title('Бенефиты')
                                ->help('Могут отображаться колонками внизу баннера'),

                            Button::make(__('Save'))
                                ->type(Color::BASIC)
                                ->icon('bs.check-circle')
                                ->method('save')
                                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value))
                        ];
                    }
                }
            ])
        ];
    }

    public function save(Banner $banner, Request $request): ?RedirectResponse
    {
        $this->permissionService->saveContentPermissionCheck($banner, $request);

        $item = $banner;
        $itemData = $request->collect('item')->except(['translation'])->toArray();
        $translationData = $request->collect('item.translation')->toArray();

        return app(EventHistoryService::class)->send(
            new UpdateEvent(
                $this->repository,
                $item->getKey(),
                $request->user()->id
            ),
            function () use ($item, $itemData, $translationData) {
                $item = $this->repository->saveFromPlatform($item, $itemData, $translationData);
                if ($item->wasRecentlyCreated) {
                    return redirect()->route('platform.systems.banner.edit', [
                        'banner' => $item->getKey()
                    ]);
                }

                Toast::info(__('Данные успешно сохранены'));

                return null;
            }
        );
    }
}
