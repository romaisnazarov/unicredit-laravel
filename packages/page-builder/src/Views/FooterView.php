<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Views;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Collection as SupportCollection;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Rows;
use Orchid\Support\Color;
use Psr\SimpleCache\InvalidArgumentException;
use Tech\MainKernel\Traits\Cachable;
use Tech\Page\Builder\Enums\Menu\FooterPosition;
use Tech\Page\Builder\Model\Menu\MenuType;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Model\PageBuilders\SectionSettings;
use Tech\Page\Builder\Repositories\Menu\MenuRepository;
use Tech\Page\Builder\Repositories\Menu\MenuTypeRepository;
use Tech\Page\Builder\Repositories\Pages\PageSectionBuilderRepository;
use Tech\Page\Builder\Repositories\Pages\SiteSectionTypeRepository;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Page\Builder\Services\Settings\SettingService;
use Tech\Page\Builder\Services\SiteDictionaryService;
use Tech\Various\Content\Services\Platform\ModelSaver;

final class FooterView extends AbstractView
{
    use Cachable;

    protected const string CACHE_KEY = 'footer';

    protected const array DICTIONARY_KEYS = [
        'mobile_application', 'ios_android_huawei',
        'free_calls_russia', 'online_chat', 'unicredit_bank_general_license'
    ];

    protected const array SETTINGS_KEYS = [
        'phone_number_by_russia', 'phone_number', 'mobile_app_huawei_link',
        'mobile_app_play_market_link', 'mobile_app_appstore_link',
        'online_chat_working_hours', 'vk_social_link', 'youtube_link', 'x_social_link'
    ];

    public function __construct(
        protected MenuTypeRepository           $menuTypeRepository,
        protected MenuRepository               $menuRepository,
        protected PageSectionBuilderRepository $pageSectionBuilderRepository,
        protected SiteSectionTypeRepository    $siteSectionTypeRepository,
        protected SiteDictionaryService        $dictionaryService,
        protected SettingService               $settingService,
        protected ModelSaver                   $modelSaver,
        protected SectionSettings              $sectionSettings,
    ) {
    }

    public static function name(): string
    {
        return 'Футер';
    }

    public static function slug(): string
    {
        return 'footer:base';
    }

    public function prepareData(array $menuTypesId, string $locale, array $urlSegments): array
    {
        $dictionary = $this->dictionaryService->getMapByCodes(self::DICTIONARY_KEYS);
        $mapPositionMenuTree = $menuTypesId !== [] ? $this->getMapPositionMenuByTypesId($menuTypesId) : null;
        $languages = $this->languages($locale, $urlSegments);
        $language = $this->findCurrentLanguage($languages);
        $settings = $this->settingService->getMultiple(self::SETTINGS_KEYS, $locale);
        $sectionSettings = $this->pageSectionBuilder->translation_or_default?->settings;
        $siteSections = $this->prepareSiteSections();
        $currentSectionTopPageUrl = $this->currentSectionTopPageUrl($siteSections);

        return [
            'settings' => $settings,
            'dictionary' => $dictionary,
            'languages' => $languages,
            'language' => $language,
            'menu_left' => $mapPositionMenuTree?->get(FooterPosition::LEFT->value),
            'menu_middle' => $mapPositionMenuTree?->get(FooterPosition::MIDDLE->value),
            'menu_right' => $mapPositionMenuTree?->get(FooterPosition::RIGHT->value),
            'menu_bottom' => $mapPositionMenuTree?->get(FooterPosition::BOTTOM->value),
            'menu_information' => $mapPositionMenuTree?->get(FooterPosition::INFORMATION->value),
            'site_sections' => $siteSections,
            'section_settings' => $sectionSettings,
            'current_section_top_page_url' => $currentSectionTopPageUrl,
        ];
    }

    /**
     * @throws InvalidArgumentException
     */
    public function view(Request $request): void
    {
        $locale = app()->getLocale();

        /** @var list<string> $urlSegments */
        $urlSegments = $request->segments();

        $this->pageSectionBuilder->load([
            'pivot_menu_types'
        ]);

        /** @var list<string> $menuTypesId */
        $menuTypesId = $this->pageSectionBuilder->pivot_menu_types->pluck('menu_type_id')->toArray();

        sort($menuTypesId);
        $this->data = $this->withCache()->prepareData($menuTypesId, $locale, $urlSegments);
        $this->template = 'page-builder::components.footer.base';
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        $sectionBuilder->loadMissing('pivot_menu_types');
        $sectionBuilder->loadMissing('menu_types');
        $menuTypeValues = $sectionBuilder->pivot_menu_types->pluck('menu_type_id', 'position');
        $menuTypes = $this->menuTypeRepository->getAll(['id', 'title']);

        return [
            'Меню' => new class ($menuTypeValues, $menuTypes) extends Rows {
                /**
                 * @param SupportCollection<value-of<FooterPosition>, string>|null $menuTypeValues
                 * @param Collection<int, MenuType> $menuTypes
                 */
                public function __construct(protected ?SupportCollection $menuTypeValues, protected Collection $menuTypes)
                {
                }

                protected function fields(): iterable
                {
                    $this->query['section']['menu_types'] = $this->menuTypeValues?->toArray();

                    return [
                        Select::make('section.menu_types.'.FooterPosition::INFORMATION->value)
                            ->title('Информационное меню')
                            ->options($this->menuTypes->pluck('title', 'id'))
                            ->empty('Не указано'),

                        Select::make('section.menu_types.'.FooterPosition::LEFT->value)
                            ->title('Левое меню')
                            ->options($this->menuTypes->pluck('title', 'id'))
                            ->empty('Не указано'),

                        Select::make('section.menu_types.'.FooterPosition::MIDDLE->value)
                            ->title('Среднее меню')
                            ->options($this->menuTypes->pluck('title', 'id'))
                            ->empty('Не указано'),

                        Select::make('section.menu_types.'.FooterPosition::RIGHT->value)
                            ->title('Правое меню')
                            ->options($this->menuTypes->pluck('title', 'id'))
                            ->empty('Не указано'),

                        Select::make('section.menu_types.'.FooterPosition::BOTTOM->value)
                            ->title('Нижнее меню')
                            ->options($this->menuTypes->pluck('title', 'id'))
                            ->empty('Не указано'),
                        Button::make(__('Save'))
                            ->type(Color::BASIC)
                            ->icon('bs.check-circle')
                            ->method('save')
                    ];
                }
            }
        ];
    }

    public function savePlatform(Request $request, PageSectionBuilder $sectionBuilder): bool
    {
        $sectionData = $request->collect('section');
        $dataForSave = $this->modelSaver->prepareData($sectionData, ['menu_types']);
        if (isset($dataForSave['main']['sync']['menu_types'])) {
            $dataForSave['main']['sync']['menu_types'] = collect($dataForSave['main']['sync']['menu_types'])
                ->filter()
                ->mapWithKeys(static fn ($menuType, $key) => [
                    $menuType => ['position' => $key]
                ])
                ->toArray();
        }
        $syncClosure = $this->modelSaver->makeSyncClosure();
        $this->modelSaver->saveFromPlatform($sectionBuilder, $dataForSave, $syncClosure);

        return true;
    }

    public function useFullSectionSave(): bool
    {
        return true;
    }
}
