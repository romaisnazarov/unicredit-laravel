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
use Tech\MainKernel\Services\CookieService;
use Tech\MainKernel\Traits\Cachable;
use Tech\Page\Builder\Enums\Menu\HeaderPosition;
use Tech\Page\Builder\Model\Menu\MenuType;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Repositories\Menu\MenuRepository;
use Tech\Page\Builder\Repositories\Menu\MenuTypeRepository;
use Tech\Page\Builder\Repositories\Pages\PageSectionBuilderRepository;
use Tech\Page\Builder\Repositories\Pages\SiteSectionTypeRepository;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Page\Builder\Services\Settings\SettingService;
use Tech\Page\Builder\Services\SiteDictionaryService;
use Tech\Various\Content\Services\Platform\ModelSaver;

final class HeaderView extends AbstractView
{
    use Cachable;

    protected const string CACHE_KEY = 'header';

    protected const array SETTINGS_KEYS = [
        'login_personal_account_link'
    ];

    public function __construct(
        protected MenuTypeRepository           $menuTypeRepository,
        protected MenuRepository               $menuRepository,
        protected PageSectionBuilderRepository $pageSectionBuilderRepository,
        protected SiteSectionTypeRepository    $siteSectionTypeRepository,
        protected SiteDictionaryService        $dictionaryService,
        protected SettingService               $settingService,
        protected ModelSaver                   $modelSaver,
        protected CookieService                $cookieService,
    ) {
    }

    public static function name(): string
    {
        return 'Хэдер';
    }

    public static function slug(): string
    {
        return 'header:base';
    }

    public function prepareData(array $menuTypesId, string $locale, array $urlSegments): array
    {
        $dictionary = $this->dictionaryService->getMapByCodes(config('page-builder.dictionary_keys'));
        $mapPositionMenuTree = $menuTypesId !== [] ? $this->getMapPositionMenuByTypesId($menuTypesId) : null;
        $siteSections = $this->prepareSiteSections();
        $languages = $this->languages($locale, $urlSegments);
        $language = $this->findCurrentLanguage($languages);
        $settings = $this->settingService->getMultiple(self::SETTINGS_KEYS, $locale);
        $currentSectionTopPageUrl = $this->currentSectionTopPageUrl($siteSections);

        return [
            'settings' => $settings,
            'dictionary' => $dictionary,
            'languages' => $languages,
            'language' => $language,
            'menu_tree_top' => $mapPositionMenuTree?->get(HeaderPosition::TOP->value),
            'menu_tree_bottom' => $mapPositionMenuTree?->get(HeaderPosition::BOTTOM->value),
            'menu_tree_mobile_bottom' => $mapPositionMenuTree?->get(HeaderPosition::MOBILE_BOTTOM->value),
            'site_sections' => $siteSections,
            'current_section_top_page_url' => $currentSectionTopPageUrl,
            'is_footer_mobile_menu' => !empty($mapPositionMenuTree?->get(HeaderPosition::MOBILE_BOTTOM->value))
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

        $siteSectionTypeId = $this->pageBuilder->getAttribute('site_section_type_id');

        $this->pageSectionBuilder->load([
            'pivot_menu_types'
        ]);

        /** @var list<string> $menuTypesId */
        $menuTypesId = $this->pageSectionBuilder->pivot_menu_types->pluck('menu_type_id')->toArray();

        $warning = $this->cookieService->setWarningAndCookie($locale, $siteSectionTypeId, $request);

        sort($menuTypesId);

        $this->data = [
            'warning' => $warning,
            ...$this
                ->withCacheByKey('header_'.$this->pageBuilder->id)
                ->prepareData($menuTypesId, $locale, $urlSegments)
        ];

        $this->template = 'page-builder::components.header.base';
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
                 * @param SupportCollection<value-of<HeaderPosition>, string>|null $menuTypeValues
                 * @param Collection<int, MenuType> $menuTypes
                 */
                public function __construct(protected ?SupportCollection $menuTypeValues, protected Collection $menuTypes)
                {
                }

                protected function fields(): iterable
                {
                    $this->query['section']['menu_types'] = $this->menuTypeValues?->toArray();

                    return [
                        Select::make('section.menu_types.'.HeaderPosition::TOP->value)
                            ->title('Верхнее меню')
                            ->options($this->menuTypes->pluck('title', 'id'))
                            ->empty('Не указано'),
                        Select::make('section.menu_types.'.HeaderPosition::BOTTOM->value)
                            ->title('Нижнее меню')
                            ->options($this->menuTypes->pluck('title', 'id'))
                            ->empty('Не указано'),
                        Select::make('section.menu_types.'.HeaderPosition::MOBILE_BOTTOM->value)
                            ->title('Нижнее мобильное меню')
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
