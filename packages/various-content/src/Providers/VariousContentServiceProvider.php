<?php

declare(strict_types=1);

namespace Tech\Various\Content\Providers;

use Illuminate\Support\ServiceProvider;
use Tech\Migrator\Services\RegisterMigration;
use Tech\Model\Action\Services\Virtual\VirtualTreeRegistry;
use Tech\Page\Builder\Services\Builder\Sections;
use Tech\Various\Content\ContentMigrations\BannersMigration;
use Tech\Various\Content\ContentMigrations\BenefitMigration;
use Tech\Various\Content\ContentMigrations\CoinMigration;
use Tech\Various\Content\ContentMigrations\DocumentMigration;
use Tech\Various\Content\ContentMigrations\FaqGroupMigration;
use Tech\Various\Content\ContentMigrations\FaqMigration;
use Tech\Various\Content\ContentMigrations\InformationItemBannerMigration;
use Tech\Various\Content\ContentMigrations\InformationItemBenefitMigration;
use Tech\Various\Content\ContentMigrations\InformationItemDocumentMigration;
use Tech\Various\Content\ContentMigrations\InformationItemInformationMigration;
use Tech\Various\Content\ContentMigrations\InformationItemMigration;
use Tech\Various\Content\ContentMigrations\InformationItemProgramMigration;
use Tech\Various\Content\ContentMigrations\InformationItemUniversalCardCategoryMigration;
use Tech\Various\Content\ContentMigrations\InformationMigration;
use Tech\Various\Content\ContentMigrations\InformationTabMigration;
use Tech\Various\Content\ContentMigrations\InformationTabSortMigration;
use Tech\Various\Content\ContentMigrations\NewsMigration;
use Tech\Various\Content\ContentMigrations\NewsNewsTagMigration;
use Tech\Various\Content\ContentMigrations\NewsTagMigration;
use Tech\Various\Content\ContentMigrations\OfferCategoryMigration;
use Tech\Various\Content\ContentMigrations\OfferMigration;
use Tech\Various\Content\ContentMigrations\PageSectionBuilderBannerMigration;
use Tech\Various\Content\ContentMigrations\PageSectionBuilderBenefitMigration;
use Tech\Various\Content\ContentMigrations\PageSectionBuilderDocumentMigration;
use Tech\Various\Content\ContentMigrations\PageSectionBuilderFaqGroupMigration;
use Tech\Various\Content\ContentMigrations\PageSectionBuilderInformationMigration;
use Tech\Various\Content\ContentMigrations\PageSectionBuilderProgramCategoryMigration;
use Tech\Various\Content\ContentMigrations\PageSectionBuilderProgramMigration;
use Tech\Various\Content\ContentMigrations\PageSectionUniversalCardCategoryCategoryMigration;
use Tech\Various\Content\ContentMigrations\ProgramCategoryMigration;
use Tech\Various\Content\ContentMigrations\ProgramsMigration;
use Tech\Various\Content\ContentMigrations\SeoSettingMigration;
use Tech\Various\Content\ContentMigrations\UniversalCardCategoryMigration;
use Tech\Various\Content\ContentMigrations\UniversalCardMigration;
use Tech\Various\Content\ContentMigrations\PartnerMigration;
use Tech\Various\Content\RelationTree\BannerRelationTree;
use Tech\Various\Content\RelationTree\PageSectionBuilderRelationTree;
use Tech\Various\Content\Services\NavigationChain\NavigationChain;
use Tech\Various\Content\Views\BannerListView;
use Tech\Various\Content\Views\BenefitView;
use Tech\Various\Content\Views\BreadcrumbsView;
use Tech\Various\Content\Views\CoinListView;
use Tech\Various\Content\Views\EditorView;
use Tech\Various\Content\Views\ErrorPageContentView;
use Tech\Various\Content\Views\FaqGroupView;
use Tech\Various\Content\Views\FaqView;
use Tech\Various\Content\Views\GlobalSearchView;
use Tech\Various\Content\Views\NewDetailView;
use Tech\Various\Content\Views\NewsListWithFilterView;
use Tech\Various\Content\Views\ProgramAndUniversalCardsView;
use Tech\Various\Content\Views\ProgramView;
use Tech\Various\Content\Views\TableView;
use Tech\Various\Content\Views\InformationView;
use Tech\Various\Content\Views\MenuAndPictureView;
use Tech\Various\Content\Views\NoteView;
use Tech\Various\Content\Views\ProgramListView;
use Tech\Various\Content\Views\BenefitAndUniversalCardsView;
use Tech\Various\Content\Views\BannerView;
use Tech\Various\Content\Views\BenefitTabView;
use Tech\Various\Content\Views\CalculateView;
use Tech\Various\Content\Views\CashbackView;
use Tech\Various\Content\Views\DocumentListView;
use Tech\Various\Content\Views\ListView;
use Tech\Various\Content\Views\NewsListView;
use Tech\Various\Content\Views\OfferTabView;
use Tech\Various\Content\Views\SearchView;
use Tech\Various\Content\Views\SimpleCardListView;
use Tech\Various\Content\Views\TemplatePageSectionHeaderView;
use Tech\Various\Content\Views\UniversalCardListView;

final class VariousContentServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');
        $this->loadViewsFrom(__DIR__.'/../../resources/views', 'various-content');
        $this->mergeConfigFrom(__DIR__.'/../../config/various-content.php', 'various-content');

        app(RegisterMigration::class)
            ->add(BannersMigration::class)
            ->add(PageSectionBuilderBannerMigration::class)
            ->add(NewsMigration::class)
            ->add(NewsTagMigration::class)
            ->add(NewsNewsTagMigration::class)
            ->add(OfferCategoryMigration::class)
            ->add(OfferMigration::class)
            ->add(DocumentMigration::class)
            ->add(PageSectionBuilderDocumentMigration::class)
            ->add(UniversalCardCategoryMigration::class)
            ->add(UniversalCardMigration::class)
            ->add(PageSectionUniversalCardCategoryCategoryMigration::class)
            ->add(BenefitMigration::class)
            ->add(PageSectionBuilderBenefitMigration::class)
            ->add(ProgramsMigration::class)
            ->add(ProgramCategoryMigration::class)
            ->add(PageSectionBuilderProgramMigration::class)
            ->add(PartnerMigration::class)
            ->add(InformationMigration::class)
            ->add(InformationTabMigration::class)
            ->add(InformationTabSortMigration::class)
            ->add(InformationItemMigration::class)
            ->add(InformationItemBannerMigration::class)
            ->add(InformationItemDocumentMigration::class)
            ->add(InformationItemInformationMigration::class)
            ->add(InformationItemProgramMigration::class)
            ->add(InformationItemUniversalCardCategoryMigration::class)
            ->add(InformationItemBenefitMigration::class)
            ->add(PageSectionBuilderInformationMigration::class)
            ->add(CoinMigration::class)
            ->add(FaqGroupMigration::class)
            ->add(FaqMigration::class)
            ->add(PageSectionBuilderFaqGroupMigration::class)
            ->add(PageSectionBuilderProgramCategoryMigration::class)
            ->add(SeoSettingMigration::class);


        $this->app->make(Sections::class)
            ->add(EditorView::class)
            ->add(OfferTabView::class)
            ->add(NewsListView::class)
            ->add(NewsListWithFilterView::class)
            ->add(CalculateView::class)
            ->add(MenuAndPictureView::class)
            ->add(SearchView::class)
            ->add(BenefitTabView::class)
            ->add(CashbackView::class)
            ->add(BannerView::class)
            ->add(DocumentListView::class)
            ->add(ListView::class)
            ->add(BenefitAndUniversalCardsView::class)
            ->add(ProgramAndUniversalCardsView::class)
            ->add(SimpleCardListView::class)
            ->add(ProgramListView::class)
            ->add(ProgramView::class)
            ->add(BannerListView::class)
            ->add(BreadcrumbsView::class)
            ->add(TemplatePageSectionHeaderView::class)
            ->add(UniversalCardListView::class)
            ->add(BenefitView::class)
            ->add(InformationView::class)
            ->add(FaqView::class)
            ->add(TableView::class)
            ->add(NoteView::class)
            ->add(ErrorPageContentView::class)
            ->add(NewDetailView::class)
            ->add(CoinListView::class)
            ->add(FaqGroupView::class)
            ->add(GlobalSearchView::class);

        app(VirtualTreeRegistry::class)
            ->register(BannerRelationTree::class)
            ->register(PageSectionBuilderRelationTree::class);
    }

    public function register(): void
    {
        $this->app->singleton(NavigationChain::class, static fn () => new NavigationChain());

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
            RoutePublicServiceProvider::class,
            PlatformProvider::class
        ];
    }
}
