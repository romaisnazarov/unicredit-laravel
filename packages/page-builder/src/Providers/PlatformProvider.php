<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Providers;

use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;
use Orchid\Platform\ItemPermission;
use Orchid\Screen\Actions\Menu;
use Orchid\Support\Facades\Dashboard;
use Tabuna\Breadcrumbs\Trail;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\MainKernel\Providers\Platform\BasePlatformProvider;
use Tech\Page\Builder\Http\Controllers\Api\Platform\PageTreeController;
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;
use Tech\Page\Builder\Model\PageBuilders\PageBuilderScript;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Model\Settings\Setting;
use Tech\Page\Builder\Platform\Screens\Menu\MenuEditScreen;
use Tech\Page\Builder\Platform\Screens\Menu\MenuListScreen;
use Tech\Page\Builder\Platform\Screens\Menu\MenuTypeListScreen;
use Tech\Page\Builder\Platform\Screens\Page\PageBuilderEditScreen;
use Tech\Page\Builder\Platform\Screens\Page\PageBuilderListScreen;
use Tech\Page\Builder\Platform\Screens\Page\PageSectionBuilderEditScreen;
use Tech\Page\Builder\Platform\Screens\Page\PageSectionBuilderListScreen;
use Tech\Page\Builder\Platform\Screens\Page\PageBuilderScriptListScreen;
use Tech\Page\Builder\Platform\Screens\Page\PageBuilderScriptEditScreen;
use Tech\Page\Builder\Platform\Screens\Page\PageBuilderScriptByPageEditScreen;
use Tech\Page\Builder\Platform\Screens\Page\PageTreeScreen;
use Tech\Page\Builder\Platform\Screens\Page\SiteSectionTypeListScreen;
use Tech\Page\Builder\Platform\Screens\Schedule\ScheduleDocumentListScreen;
use Tech\Page\Builder\Platform\Screens\Schedule\SchedulePageListScreen;
use Tech\Page\Builder\Platform\Screens\Settings\SettingEditScreen;
use Tech\Page\Builder\Platform\Screens\Settings\SettingListScreen;
use Tech\Page\Builder\Platform\Screens\SiteDictionaryListScreen;
use Tech\Page\Builder\Platform\Screens\WarningInfo\WarningInfoListScreen;

final class PlatformProvider extends BasePlatformProvider
{
    public function routes(Router $router): void
    {
        Route::screen('pages/tree', PageTreeScreen::class)
            ->name('platform.systems.pages.tree')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent('platform.systems.pages')
                ->push(__('Дерево страниц'), route('platform.systems.pages.tree')));

        Route::screen('pages/create', PageBuilderEditScreen::class)
            ->name('platform.systems.pages.create')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent('platform.systems.pages')
                ->push(__('Create'), route('platform.systems.pages.create')));

        Route::screen('pages/{page}/main', PageBuilderEditScreen::class)
            ->name('platform.systems.pages.main')
            ->breadcrumbs(function (Trail $trail, PageBuilder $page): void {
                $trail->parent('platform.systems.pages');

                $pagesForBreadcrumb = [];
                $curPage = $page;
                while ($curPage->parent !== null) {
                    $pagesForBreadcrumb[] = $curPage->parent;
                    $curPage = $curPage->parent;
                }

                $pagesForBreadcrumb = array_reverse($pagesForBreadcrumb);

                foreach ($pagesForBreadcrumb as $pageForBreadcrumb) {
                    $trail->push(
                        $pageForBreadcrumb->translation?->title ?? '',
                        route('platform.systems.pages', [$pageForBreadcrumb])
                    );
                }

                $pageVersion = $page->version_data['version'] ?? null;

                $trail->push(
                    sprintf(
                        '%s%s',
                        $page->checkIsVersion() ? '[Версия '.$pageVersion.'] ' : '',
                        $page->translation_or_default?->title ?? ''
                    ),
                    route('platform.systems.pages.main', [$page])
                );
            });

        Route::screen('pages/{page}/sections', PageSectionBuilderListScreen::class)
            ->name('platform.systems.pages.sections')
            ->breadcrumbs(function (Trail $trail, PageBuilder $page): void {
                $trail->parent('platform.systems.pages');

                $pagesForBreadcrumb = [];
                $curPage = $page;
                while ($curPage->parent !== null) {
                    $pagesForBreadcrumb[] = $curPage->parent;
                    $curPage = $curPage->parent;
                }

                $pagesForBreadcrumb = array_reverse($pagesForBreadcrumb);

                foreach ($pagesForBreadcrumb as $pageForBreadcrumb) {
                    $trail->push(
                        $pageForBreadcrumb->translation?->title ?? '',
                        route('platform.systems.pages', [$pageForBreadcrumb])
                    );
                }
                $pageVersion = $page->version_data['version'] ?? null;

                $trail->push(
                    sprintf(
                        '%s%s',
                        $page->checkIsVersion() ? '[Версия '.$pageVersion.'] ' : '',
                        $page->translation_or_default?->title ?? ''
                    ),
                    route('platform.systems.pages.main', [$page])
                );

                $trail->push('Все секции', route(
                    'platform.systems.pages.sections',
                    $page
                ));
            });

        Route::screen('pages/{page}/sections/{section}/main', PageSectionBuilderEditScreen::class)
            ->name('platform.systems.pages.sections.main')
            ->breadcrumbs(
                fn (Trail $trail, PageBuilder $page, PageSectionBuilder $section) => $trail
                    ->parent('platform.systems.pages')
                    ->push(sprintf(
                        '%s%s',
                        $page->checkIsVersion() ? '[Версия '.($page->version_data['version'] ?? null).'] ' : '',
                        $page->translation_or_default?->title ?? ''
                    ), route('platform.systems.pages.main', $page))
                    ->push('Все секции', route('platform.systems.pages.sections', $page))
                    ->push(
                        'Секция '.$section->translation_or_default?->title,
                        route('platform.systems.pages.sections.main', [
                            'page' => $page,
                            'section' => $section
                        ])
                    )
            );

        Route::screen('pages/{page}/scripts/create', PageBuilderScriptByPageEditScreen::class)
            ->name('platform.systems.pages.page_scripts.create')
            ->breadcrumbs(function (Trail $trail, PageBuilder $page): void {
                $trail->parent(config('platform.index'))
                    ->push($page->translation_or_default?->title, route('platform.systems.pages.main', $page))
                    ->push(__('Create'), route('platform.systems.pages.page_scripts.create', [$page]));
            });

        Route::screen('pages/{page}/scripts/{pageScript}/edit', PageBuilderScriptByPageEditScreen::class)
            ->name('platform.systems.pages.page_scripts.edit')
            ->breadcrumbs(function (Trail $trail, PageBuilder $page, PageBuilderScript $pageScript): void {
                $trail->parent(config('platform.index'))
                    ->push($page->translation_or_default?->title, route('platform.systems.pages.main', $page))
                    ->push(__('Edit'), route('platform.systems.pages.page_scripts.edit', [$page, $pageScript]));
            });

        Route::screen('page-trees/{parentId?}', PageBuilderListScreen::class)
            ->name('platform.systems.pages')
            ->breadcrumbs(function (Trail $trail, ?string $parentId = null): void {
                $trail->parent(config('platform.index'));

                if ($parentId !== null) {
                    $page = PageBuilder::query()->with(['parent', 'translation'])->where('id', $parentId)->first();

                    $trail->push(
                        $page->translation?->title ?? '',
                        route('platform.systems.pages.main', [$page])
                    );
                }

                $trail->push('Список страниц', route('platform.systems.pages', [
                    'parentId' => $parentId
                ]));
            });

        Route::screen('page-scripts', PageBuilderScriptListScreen::class)
            ->name('platform.systems.pages.scripts')
            ->breadcrumbs(
                fn (Trail $trail) =>
                $trail->parent(config('platform.index'))
            );

        Route::screen('page-scripts/create', PageBuilderScriptEditScreen::class)
            ->name('platform.systems.pages.scripts.create')
            ->breadcrumbs(function (Trail $trail): void {
                $trail->parent(config('platform.index'))
                    ->push('Список скриптов', route('platform.systems.pages.scripts'))
                    ->push(__('Create'), route('platform.systems.pages.scripts.create'));
            });

        Route::screen('page-scripts/{pageScript}/edit', PageBuilderScriptEditScreen::class)
            ->name('platform.systems.pages.scripts.edit')
            ->breadcrumbs(function (Trail $trail, PageBuilderScript $pageScript): void {
                $trail->parent(config('platform.index'))
                    ->push('Список скриптов', route('platform.systems.pages.scripts'))
                    ->push(__('Edit'), route('platform.systems.pages.scripts.edit', $pageScript));
            });

        Route::screen('site-section-types/{sectionType?}', SiteSectionTypeListScreen::class)
            ->name('platform.systems.site.section.types')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Разделы сайта'));

        Route::screen('settings', SettingListScreen::class)
            ->name('platform.systems.settings')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Настройки'));

        Route::screen('settings/{item}/edit', SettingEditScreen::class)
            ->name('platform.systems.settings.edit')
            ->breadcrumbs(fn (Trail $trail, Setting $item) => $trail
                ->parent(config('platform.index'))
                ->push('Настройки', \route('platform.systems.settings'))
                ->push($item->getAttribute('code')));

        Route::screen('menu-types', MenuTypeListScreen::class)
            ->name('platform.systems.menu.types')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Типы меню'));


        Route::screen('menu-types/{type}/tree/create/{parentId?}', MenuEditScreen::class)
            ->name('platform.systems.menu.types.tree.create')
            ->breadcrumbs(fn (Trail $trail, $type, $parentId = null) => $trail
                ->parent(config('platform.index'))
                ->push('Список элементов', \route('platform.systems.menu.types.tree', [
                    'type' => $type,
                    'parentId' => $parentId
                ]))
                ->push('Создание', route('platform.systems.menu.types.tree.create', [
                    'type' => $type,
                    'parentId' => $parentId
                ])));

        Route::screen('menu-types/{type}/tree/{menu}/edit/{parentId?}', MenuEditScreen::class)
            ->name('platform.systems.menu.types.tree.edit')
            ->breadcrumbs(fn (Trail $trail, $type, $menu, $parentId = null) => $trail
                ->parent(config('platform.index'))
                ->push('Список элементов', \route('platform.systems.menu.types.tree', [
                    'type' => $type,
                    'parentId' => $parentId
                ]))
                ->push('Обновление', route('platform.systems.menu.types.tree.edit', [
                    'type' => $type,
                    'menu' => $menu,
                    'parentId' => $parentId
                ])));

        Route::screen('menu-types/{type}/tree-list/{parentId?}', MenuListScreen::class)
            ->name('platform.systems.menu.types.tree')
            ->breadcrumbs(fn (Trail $trail, $type, $parentId = null) => $trail
                ->parent(config('platform.index'))
                ->push('Типы', route('platform.systems.menu.types'))
                ->push('Элементы меню', route('platform.systems.menu.types.tree', [
                    'type' => $type,
                    'parentId' => $parentId
                ])));

        Route::screen('site-dictionaries', SiteDictionaryListScreen::class)
            ->name('platform.systems.site.dictionaries')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Словарь'));

        Route::screen('warning-info', WarningInfoListScreen::class)
            ->name('platform.systems.warning.info')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Уведомления сайта'));

        Route::get('api/page-tree/', [PageTreeController::class, 'tree'])->name('platform.systems.api.pages.tree');
        Route::post('api/page-tree/move', [PageTreeController::class, 'move'])->name('platform.systems.api.pages.tree.move');

        Route::screen('schedule/pages', SchedulePageListScreen::class)
            ->name('platform.systems.schedule.pages')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Отложенные страницы'));

        Route::screen('schedule/documents', ScheduleDocumentListScreen::class)
            ->name('platform.systems.schedule.documents')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Отложенные документы'));
    }

    /**
     * Register the application menu.
     *
     * @return Menu[]
     */
    public function menu(): array
    {
        Dashboard::addMenuSubElements('share-content', [
            Menu::make(__('Типы меню'))
                ->route('platform.systems.menu.types')
                ->sort(100),
        ]);

        return [
            Menu::make('Страницы')
                ->list([
                    Menu::make(__('Список страниц'))
                        ->route('platform.systems.pages'),

                    Menu::make(__('Список разделов сайта'))
                        ->route('platform.systems.site.section.types')->active(),
                ])
                ->icon('list')
                ->sort(40)
                ->permission(PermissionType::CONTENT_LIST->value),

            Menu::make('Отложенная публикация')
                ->list([
                    Menu::make(__('Список страниц'))
                        ->route('platform.systems.schedule.pages'),

                    Menu::make(__('Список файлов'))
                        ->route('platform.systems.schedule.documents')->active(),
                ])
                ->icon('list')
                ->sort(55)
                ->permission(PermissionType::CONTENT_LIST->value),

            Menu::make(__('Настройки'))
                ->route('platform.systems.settings')
                ->icon('gear')
                ->sort(75)
                ->permission(PermissionType::CONTENT_LIST->value),

            Menu::make(__('Словарь'))
                ->route('platform.systems.site.dictionaries')
                ->icon('book')
                ->sort(80)
                ->permission(PermissionType::CONTENT_LIST->value),

            Menu::make(__('Уведомления сайта'))
                ->route('platform.systems.warning.info')
                ->icon('lightning')
                ->sort(90)
                ->permission(PermissionType::WARNING_LIST->value),
        ];
    }

    /**
     * Register permissions for the application.
     *
     * @return ItemPermission[]
     */
    public function permissions(): array
    {
        return [
            ItemPermission::group(
                'Контент cтраниц'//, Общий контент, Настройки, Словарь, Уведомления сайта, иконки, офисы и банкоматы)'
            )
                ->addPermission(PermissionType::CONTENT_LIST->value, 'Видимость')
                ->addPermission(PermissionType::CONTENT_CREATE->value, 'Создание')
                ->addPermission(PermissionType::CONTENT_UPDATE->value, 'Обновление')
                ->addPermission(PermissionType::CONTENT_ACTIVE->value, 'Активация/Деактивация')
                ->addPermission(PermissionType::CONTENT_DELETE->value, 'Удаление'),
            ItemPermission::group(
                'Уведомления сайта'
            )
                ->addPermission(PermissionType::WARNING_LIST->value, 'Видимость')
                ->addPermission(PermissionType::WARNING_CREATE->value, 'Создание')
                ->addPermission(PermissionType::WARNING_UPDATE->value, 'Обновление')
                ->addPermission(PermissionType::WARNING_ACTIVE->value, 'Активация/Деактивация')
                ->addPermission(PermissionType::WARNING_DELETE->value, 'Удаление'),
        ];
    }
}
