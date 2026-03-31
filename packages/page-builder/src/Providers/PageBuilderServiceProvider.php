<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\ServiceProvider;
use Tech\Icons\Models\Icon;
use Tech\Migrator\Services\RegisterMigration;
use Tech\Model\Action\Services\Virtual\VirtualTreeRegistry;
use Tech\Page\Builder\Console\Commands\CopyModelCommand;
use Tech\Page\Builder\Console\Commands\CreatePagesLinksCommand;
use Tech\Page\Builder\Console\Commands\MigrateMenuPageBuilderIdsCommand;
use Tech\Page\Builder\Console\Commands\PublishScheduleCommand;
use Tech\Page\Builder\ContentMigrations\MenuMigration;
use Tech\Page\Builder\ContentMigrations\MenuTypeMigration;
use Tech\Page\Builder\ContentMigrations\PageBuilderMigration;
use Tech\Page\Builder\ContentMigrations\PageSectionBuilderMenuMigration;
use Tech\Page\Builder\ContentMigrations\SettingMigration;
use Tech\Page\Builder\ContentMigrations\PageBuilderSectionMigration;
use Tech\Page\Builder\ContentMigrations\SiteDictionaryMigration;
use Tech\Page\Builder\ContentMigrations\SiteSectionTypeMigration;
use Tech\Page\Builder\ContentMigrations\WarningInfoMigration;
use Tech\Page\Builder\RelationTree\PageBuilderRelationTree;
use Tech\Page\Builder\RelationTree\PageSectionBuilderRelationTree;
use Tech\Page\Builder\Services\Builder\Sections;
use Tech\Page\Builder\Views\Components\EditableSection;
use Tech\Page\Builder\Views\FooterView;
use Tech\Page\Builder\Views\HeaderView;
use Tech\Page\Builder\Views\PageEditLink;
use Tech\Various\Content\Models\Banners\Banner;

final class PageBuilderServiceProvider extends ServiceProvider
{
    protected const array MODEL_ID_BINDINGS = [
        'id',
    ];

    protected const array MODEL_UUID_BINDINGS = [
        'uuid',
        'banner',
    ];

    protected const array MODEL_SLUG_BINDINGS = [
        'slug',
        'icon',
    ];

    public function boot(): void
    {
        $this->app->singleton(Sections::class);

        $this->routeModelsBinding();

        app(Sections::class)
            ->add(HeaderView::class)
            ->add(FooterView::class);

        app(VirtualTreeRegistry::class)
            ->register(PageBuilderRelationTree::class)
            ->register(PageSectionBuilderRelationTree::class);

        $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');
        $this->loadViewsFrom(__DIR__.'/../../resources/views', 'page-builder');
        $this->mergeConfigFrom(__DIR__.'/../../config/page-builder.php', 'page-builder');

        $this->loadViewComponentsAs('', [
            PageEditLink::class,
        ]);

        Blade::component('editable-section', EditableSection::class);


        if ($this->app->runningInConsole()) {
            $this->commands([
                CreatePagesLinksCommand::class,
                CopyModelCommand::class,
                PublishScheduleCommand::class,
                MigrateMenuPageBuilderIdsCommand::class
            ]);
        }
        app(RegisterMigration::class)
            ->add(PageBuilderMigration::class)
            ->add(PageBuilderSectionMigration::class)
            ->add(SiteDictionaryMigration::class)
            ->add(MenuTypeMigration::class)
            ->add(MenuMigration::class)
            ->add(PageSectionBuilderMenuMigration::class)
            ->add(SettingMigration::class)
            ->add(WarningInfoMigration::class)
            ->add(SiteSectionTypeMigration::class);

        Schedule::command(PublishScheduleCommand::class)
            ->everyFiveMinutes();
    }

    public function register(): void
    {
        foreach ($this->provides() as $provider) {
            $this->app->register($provider);
        }
    }

    /**
     * @return class-string[]
     */
    public function provides(): array
    {
        return [
            PlatformProvider::class,
            RoutePublicServiceProvider::class
        ];
    }

    private function routeModelsBinding(): void
    {
        Route::patterns(array_merge(
            array_fill_keys(self::MODEL_ID_BINDINGS, '[0-9]{1,10}'),
            array_fill_keys(self::MODEL_UUID_BINDINGS, '[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}'),
            array_fill_keys(self::MODEL_SLUG_BINDINGS, '[a-zA-Z0-9-]+'),
        ));

        Route::model('banner', Banner::class);
        Route::model('icon', Icon::class);
    }
}
