<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Screens\Benefits;

use Arr;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Contracts\Fieldable;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\SimpleMDE;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Layouts\Accordion;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Screen;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\Auth\Platform\Services\PermissionService;
use Tech\History\Services\Events\EventHistoryService;
use Tech\History\Services\Events\UpdateEvent;
use Tech\Icons\Models\Icon;
use Tech\Icons\Orchid\Screens\Fields\IconSelect;
use Tech\MainKernel\Enums\BreakpointEnum;
use Tech\MainKernel\Enums\Language;
use Tech\MainKernel\Platform\Fields\EditorJs;
use Tech\MainKernel\Platform\Fields\Tools\HeaderTool;
use Tech\MainKernel\Platform\Fields\Tools\InlineDocumentTool;
use Tech\MainKernel\Platform\Fields\Tools\ListTool;
use Tech\MainKernel\Platform\Fields\Tools\StrikethroughTool;
use Tech\MainKernel\Platform\Fields\Tools\SubscriptTool;
use Tech\MainKernel\Platform\Fields\Tools\SuperscriptTool;
use Tech\MainKernel\Platform\Fields\Tools\UnderlineTool;
use Tech\Various\Content\Enums\BenefitListTemplate;
use Tech\Various\Content\Models\Benefits\Benefit;
use Tech\Various\Content\Models\Benefits\BenefitTranslation;
use Tech\Various\Content\Repositories\Benefits\BenefitRepository;
use ReflectionException;

final class BenefitEditScreen extends Screen
{
    public ?Benefit $item = null;

    public function __construct(
        protected BenefitRepository        $repository,
        private readonly PermissionService $permissionService,
    ) {
    }

    public function query(Benefit $benefit): iterable
    {
        $benefit->load([
            'translations' => static fn ($query) => $query->with(['attachments']),
            'tod'
        ]);

        $benefit->translations_group = $benefit->translations->keyBy('locale');

        return [
            'item' => $benefit,
            'admin_title' => $benefit->tod?->admin_title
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
                ->canSee(
                    $this->item?->exists && $this->item?->exists
                        ? Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value)
                        : Auth::user()?->hasAccess(PermissionType::CONTENT_UPDATE->value)
                ),
        ];
    }

    /**
     * @inheritDoc
     */
    public function layout(): iterable
    {
        return [
            $this->getMainSettingsLayout(),
            $this->getLanguageSectionsLayout(),
            $this->getSaveButtonLayout()
        ];
    }

    private function getMainSettingsLayout(): Rows
    {
        return Layout::rows([
            Switcher::make('item.active')
                ->title('Активность')
                ->sendTrueOrFalse()
                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_ACTIVE->value)),
            Input::make("admin_title")
                ->title('Заголовок в админ панели')
        ]);
    }

    private function getLanguageSectionsLayout(): Accordion
    {
        return Layout::accordion(
            collect(Language::cases())
                ->mapWithKeys(fn (Language $lang) => [
                    $lang->publicName() => $this->getLanguageLayout($lang)
                ])
                ->all()
        );
    }

    /**
     * @throws ReflectionException
     */
    private function getLanguageLayout(Language $lang): Rows
    {
        return Layout::rows([
            ...$this->getTitleFields($lang),
            ...$this->getDescriptionFields($lang),
            ...$this->getBenefitsFields($lang),
            Group::make([...$this->getUploadFields($lang)]),
            $this->getLinkFieldsGroup($lang)
        ]);
    }

    /**
     * @return Fieldable[]
     */
    private function getTitleFields(Language $lang): array
    {
        return [
            Input::make("item.translations_group.{$lang->value}.title")
                ->title($this->getLangTitle('Заголовок', $lang))
                ->required(),
            Switcher::make("item.translations_group.{$lang->value}.with_title")
                ->sendTrueOrFalse()
                ->value(false)
                ->title($this->getLangTitle('Показывать заголовок', $lang)),
            Input::make("item.translations_group.{$lang->value}.title_class")
                ->title($this->getLangTitle('Класс для заголовка', $lang))
                ->hr(),
        ];
    }

    /**
     * @return Fieldable[]
     */
    private function getDescriptionFields(Language $lang): array
    {
        return [
            EditorJs::make("item.translations_group.{$lang->value}.content")
                ->title($this->getLangTitle('Описание (редактор текста)', $lang))
                ->tools([
                    new HeaderTool(),
                    new ListTool(),
                    new InlineDocumentTool(),
                    new UnderlineTool(),
                    new StrikethroughTool(),
                    new SubscriptTool(),
                    new SuperscriptTool(),
                ]),
            SimpleMDE::make("item.translations_group.{$lang->value}.description")
                ->toolbar(['text', 'quote', 'list'])
                ->title($this->getLangTitle('Описание', $lang)),

            Switcher::make("item.translations_group.{$lang->value}.description_has_wrap")
                ->sendTrueOrFalse()
                ->title($this->getLangTitle('Оборачивать описание в DIV', $lang))
                ->hr(),
        ];
    }

    /**
     * @return Fieldable[]
     *
     * @throws ReflectionException
     */
    private function getBenefitsFields(Language $lang): array
    {
        return [
            Select::make("item.translations_group.{$lang->value}.benefits_template")
                ->title($this->getLangTitle('Шаблон бенефитов', $lang))
                ->fromEnum(BenefitListTemplate::class, 'name'),

            Matrix::make("item.translations_group.{$lang->value}.benefits")
                ->title($this->getLangTitle('Бенефиты', $lang))
                ->columns([
                    'Иконка' => 'icon',
                    'Название' => 'name',
                    'Текст' => 'text',
                ])->fields([
                    'icon' => IconSelect::make()
                        ->fromModel(Icon::class, 'name', 'slug')
                        ->empty('Не выбрана')
                ]),

            Switcher::make("item.translations_group.{$lang->value}.benefits_after_text")
                ->title('Бенефиты прижаты к тексту')
                ->sendTrueOrFalse()
                ->help('При активации прижимаются ближе к заголовку/описанию')
                ->hr(),
        ];
    }

    private function getUploadFields(Language $lang): array
    {
        return collect(BreakpointEnum::cases())
            ->map(fn ($case) => $this->createUploadField($lang, $case))
            ->all();
    }

    private function createUploadField(Language $lang, BreakpointEnum $breakpoint): Upload
    {
        return Upload::make("item.translations_group.{$lang->value}.attachments")
            ->groups(BenefitTranslation::pictureGroup($breakpoint))
            ->title(sprintf(
                '%s [%s]',
                BenefitTranslation::picturesTitleByBreakpoint($breakpoint),
                $lang->value
            ))
            ->maxFiles(1)
            ->hr();
    }

    private function getLinkFieldsGroup(Language $lang): Group
    {
        return Group::make([
            Input::make("item.translations_group.{$lang->value}.link_caption")
                ->title($this->getLangTitle('Текст ссылки', $lang)),
            Input::make("item.translations_group.{$lang->value}.link")
                ->title($this->getLangTitle('Ссылка', $lang)),
            Switcher::make("item.translations_group.{$lang->value}.link_as_button")
                ->sendTrueOrFalse()
                ->title($this->getLangTitle('Отображать кнопкой', $lang)),
        ]);
    }

    private function getLangTitle(string $title, Language $lang): string
    {
        return __(sprintf('%s [%s]', $title, $lang->value));
    }

    private function getSaveButtonLayout(): Rows
    {
        return Layout::rows([
            Button::make(__('Save'))
                ->type(Color::BASIC)
                ->icon('bs.check-circle')
                ->method('save')
                ->canSee(Auth::user()?->hasAccess(PermissionType::CONTENT_CREATE->value))
        ]);
    }

    public function save(Request $request, Benefit $benefit): ?RedirectResponse
    {
        $this->permissionService->saveContentPermissionCheck($benefit, $request);

        $itemData = $request->collect('item')->except(['translations', 'translations_group'])->toArray();
        $adminTitle = $request->get('admin_title');
        $translationsMapData = $request->collect('item.translations_group')
            ->map(static function ($item) use ($adminTitle) {
                $item['admin_title'] = $adminTitle;
                return $item;
            })
            ->toArray();

        if (!Arr::has($translationsMapData, 'ru.benefits')) {
            $translationsMapData['ru']['benefits'] = [];
        }

        return app(EventHistoryService::class)->send(
            new UpdateEvent(
                $this->repository,
                $benefit->getKey(),
                $request->user()->id
            ),
            function () use ($benefit, $itemData, $translationsMapData) {
                $this->repository->saveFromPlatform($benefit, $itemData, $translationsMapData);
                if ($benefit->wasRecentlyCreated) {
                    return redirect()->route('platform.systems.benefit.edit', [
                        'benefit' => $benefit->getKey()
                    ]);
                }

                Toast::info(__('Данные успешно сохранены'));

                return null;
            }
        );
    }
}
