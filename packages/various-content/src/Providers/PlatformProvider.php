<?php

declare(strict_types=1);

namespace Tech\Various\Content\Providers;

use Illuminate\Routing\Router;
use Orchid\Platform\ItemPermission;
use Orchid\Screen\Actions\Menu;
use Orchid\Support\Facades\Dashboard;
use Tabuna\Breadcrumbs\Trail;
use Tech\MainKernel\Providers\Platform\BasePlatformProvider;
use Tech\Various\Content\Http\Controllers\DocumentController;
use Tech\Various\Content\Models\Banners\Banner;
use Tech\Various\Content\Models\Information\InformationItem;
use Tech\Various\Content\Models\Offers\Offer;
use Tech\Various\Content\Models\Offers\OfferCategory;
use Tech\Various\Content\Models\Partner\Partner;
use Tech\Various\Content\Models\ShortCode\ShortCode;
use Tech\Various\Content\Platform\Screens\Banners\BannerEditScreen;
use Tech\Various\Content\Platform\Screens\Banners\BannerListScreen;
use Tech\Various\Content\Platform\Screens\Benefits\BenefitEditScreen;
use Tech\Various\Content\Platform\Screens\Benefits\BenefitListScreen;
use Tech\Various\Content\Platform\Screens\Coins\CoinEditScreen;
use Tech\Various\Content\Platform\Screens\Coins\CoinListScreen;
use Tech\Various\Content\Platform\Screens\Documents\DocumentEditScreen;
use Tech\Various\Content\Platform\Screens\Documents\DocumentListScreen;
use Tech\Various\Content\Platform\Screens\Banners\PageSectionBuilderBannerListScreen;
use Tech\Various\Content\Platform\Screens\Documents\PageSectionBuilderDocumentListScreen;
use Tech\Various\Content\Platform\Screens\Faq\FaqEditScreen;
use Tech\Various\Content\Platform\Screens\Faq\FaqGroupEditScreen;
use Tech\Various\Content\Platform\Screens\Faq\FaqGroupListScreen;
use Tech\Various\Content\Platform\Screens\Information\InformationEditScreen;
use Tech\Various\Content\Platform\Screens\Information\InformationItemEditScreen;
use Tech\Various\Content\Platform\Screens\Information\InformationListScreen;
use Tech\Various\Content\Platform\Screens\Information\InformationTabListScreen;
use Tech\Various\Content\Platform\Screens\News\NewsTagListScreen;
use Tech\Various\Content\Platform\Screens\News\NewsEditScreen;
use Tech\Various\Content\Platform\Screens\News\NewsListScreen;
use Tech\Various\Content\Platform\Screens\Offers\OfferCategoryEditScreen;
use Tech\Various\Content\Platform\Screens\Offers\OfferCategoryListScreen;
use Tech\Various\Content\Platform\Screens\Offers\OfferEditScreen;
use Tech\Various\Content\Platform\Screens\ShortCode\ShortCodeEditScreen;
use Tech\Various\Content\Platform\Screens\ShortCode\ShortCodeListScreen;
use Tech\Various\Content\Platform\Screens\UniversalCards\UniversalCardCategoryEditScreen;
use Tech\Various\Content\Platform\Screens\UniversalCards\UniversalCardCategoryListScreen;
use Tech\Various\Content\Platform\Screens\Partners\PartnerEditScreen;
use Tech\Various\Content\Platform\Screens\Partners\PartnerListScreen;
use Tech\Various\Content\Platform\Screens\Programs\ProgramCategoryListScreen;
use Tech\Various\Content\Platform\Screens\Programs\ProgramEditScreen;
use Tech\Various\Content\Platform\Screens\Programs\ProgramListScreen;

final class PlatformProvider extends BasePlatformProvider
{
    public function routes(Router $router): void
    {
        $this->banners($router);
        $this->news($router);
        $this->programs($router);
        $this->offers($router);
        $this->partners($router);
        $this->documents($router);
        $this->universalCards($router);
        $this->benefits($router);
        $this->information($router);
        $this->coins($router);
        $this->faq($router);
        $this->shortCode($router);
    }

    /**
     * Register the application menu.
     *
     * @return Menu[]
     */
    public function menu(): array
    {
        Dashboard::addMenuSubElements('share-content', [
            Menu::make(__('Новости'))
                ->route('platform.systems.news.list'),
            Menu::make(__('Теги новостей'))
                ->route('platform.systems.news-tags.list')
                ->divider(),
            Menu::make(__('Программы'))
                ->route('platform.systems.program.list'),
            Menu::make(__('Категории программ'))
                ->route('platform.systems.program.category.list')
                ->divider(),
            Menu::make('Баннеры')
                ->route('platform.systems.banner.list'),
            Menu::make('Универсальные карточки')
                ->route('platform.systems.universal.card.list'),
            Menu::make('Бенефиты')
                ->route('platform.systems.benefit.list'),
            Menu::make('Документы')
                ->route('platform.systems.document.list'),
            Menu::make(__('Партнеры'))
                ->route('platform.systems.partners.list')
                ->sort(600),
            Menu::make('Список информационных секций')
                ->route('platform.systems.information.list')
                ->sort(780)
                ->divider(),
            Menu::make('Справочник табов для информации')
                ->route('platform.systems.information.tab.list')
                ->sort(700),

            Menu::make('Монеты')
                ->route('platform.systems.coin.list')
                ->sort(800),

            Menu::make('Аккордеоны')
                ->route('platform.systems.faq.group.list')
                ->sort(900),

            Menu::make('Шорт-коды')
                ->route('platform.systems.short_code.list')
                ->sort(1000),
        ]);

        return [];
    }

    /**
     * Register permissions for the application.
     *
     * @return ItemPermission[]
     */
    public function permissions(): array
    {
        return [];
    }

    private function banners(Router $router): void
    {
        $router->screen('/page-section/{section}/banners', PageSectionBuilderBannerListScreen::class)
            ->name('platform.systems.page.section.banner.list')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Баннеры секции'));

        $router->screen('/banners', BannerListScreen::class)
            ->name('platform.systems.banner.list')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Баннеры'));

        $router->screen('/banners/create', BannerEditScreen::class)
            ->name('platform.systems.banner.create')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Создание баннера'));

        $router->screen('/banners/{banner}/edit', BannerEditScreen::class)
            ->name('platform.systems.banner.edit')
            ->breadcrumbs(fn (Trail $trail, Banner $banner) => $trail
                ->parent(config('platform.index'))
                ->push('Редактирование баннера '.$banner->translation_or_default?->title));
    }

    private function news(Router $router): void
    {
        $router->screen('/news/list', NewsListScreen::class)
            ->name('platform.systems.news.list')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Новости'));
        $router->screen('/news/create', NewsEditScreen::class)
            ->name('platform.systems.news.create')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Создание новости'));
        $router->screen('/news/{news}/edit', NewsEditScreen::class)
            ->name('platform.systems.news.edit')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Список новостей', route('platform.systems.news.list'))
                ->push('Редактирование новости'));

        $router->screen('/news-tags/list', NewsTagListScreen::class)
            ->name('platform.systems.news-tags.list')
            ->breadcrumbs(
                fn (Trail $trail) => $trail
                    ->parent('platform.main')
                    ->push('Теги новостей')
            );
    }

    private function programs(Router $router): void
    {
        $router->screen('/program/list', ProgramListScreen::class)
            ->name('platform.systems.program.list')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Программы'));
        $router->screen('/program/create', ProgramEditScreen::class)
            ->name('platform.systems.program.create')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Создание программы'));

        $router->screen('/program/{program}/edit', ProgramEditScreen::class)
            ->name('platform.systems.program.edit')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Список программ', route('platform.systems.program.list'))
                ->push('Редактирование программы'));

        $router->screen('/program/category/list', ProgramCategoryListScreen::class)
            ->name('platform.systems.program.category.list')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Категории программ'));
    }

    private function offers(Router $router): void
    {
        $router->screen('/offer-categories', OfferCategoryListScreen::class)
            ->name('platform.systems.offer.category.list')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Категории предложений'));

        $router->screen('/offer-categories/create', OfferCategoryEditScreen::class)
            ->name('platform.systems.offer.category.create')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Список категорий', route('platform.systems.offer.category.list'))
                ->push('Создание категории предложений'));

        $router->screen('/offer-categories/{item}/edit', OfferCategoryEditScreen::class)
            ->name('platform.systems.offer.category.edit')
            ->breadcrumbs(fn (Trail $trail, OfferCategory $item) => $trail
                ->parent(config('platform.index'))
                ->push('Список категорий', route('platform.systems.offer.category.list', [
                    'section' => request('section')
                ]))
                ->push('Обновление категории - '.$item?->getAttribute('translation_or_default')?->getAttribute('title')));

        $router->screen('/offers/{item}/edit', OfferEditScreen::class)
            ->name('platform.systems.offer.edit')
            ->breadcrumbs(fn (Trail $trail, Offer $item) => $trail
                ->parent(config('platform.index'))
                ->push('Список категорий', route('platform.systems.offer.category.list', [
                    'section' => request('section')
                ]))
                ->push('Обновление предложения - '.$item?->getAttribute('translation_or_default')?->getAttribute('title')));
    }

    private function partners(Router $router): void
    {
        $router->screen('/partners', PartnerListScreen::class)
            ->name('platform.systems.partners.list')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Партнеры'));

        $router->screen('/partners/create', PartnerEditScreen::class)
            ->name('platform.systems.partners.create')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Создание партнера'));

        $router->screen('/partners/{item}/edit', PartnerEditScreen::class)
            ->name('platform.systems.partners.edit')
            ->breadcrumbs(fn (Trail $trail, Partner $item) => $trail
                ->parent(config('platform.index'))
                ->push('Редактирование партнера '.$item->translation_or_default?->title));
    }

    protected function documents(Router $router): void
    {
        $router->screen('/page-section/{section}/documents', PageSectionBuilderDocumentListScreen::class)
            ->name('platform.systems.page.section.document.list')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Документы секции'));

        $router->screen('/documents', DocumentListScreen::class)
            ->name('platform.systems.document.list')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Документы'));

        $router->screen('/documents/create', DocumentEditScreen::class)
            ->name('platform.systems.document.create')
            ->breadcrumbs(
                fn (Trail $trail) => $trail
                    ->parent(config('platform.index'))
                    ->push('Документы', route('platform.systems.document.list'))
                    ->push('Создание документа')
            );

        $router->screen('/documents/{document}/edit', DocumentEditScreen::class)
            ->name('platform.systems.document.edit')
            ->breadcrumbs(
                fn (Trail $trail) => $trail
                    ->parent(config('platform.index'))
                    ->push('Документы', route('platform.systems.document.list'))
                    ->push('Редактирование документа')
            );

        $router->get('/api/v1/documents/{uuid}', [DocumentController::class, 'showForEditor']); //todo: вывести отдельно, например в отдельный провайдер
    }

    protected function universalCards(Router $router): void
    {
        $router->screen('/universal-card-sections', UniversalCardCategoryListScreen::class)
            ->name('platform.systems.universal.card.list')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Универсальные карточки'));


        $router->screen('/universal-card-sections/create', UniversalCardCategoryEditScreen::class)
            ->name('platform.systems.universal.card.create')
            ->breadcrumbs(
                fn (Trail $trail) => $trail
                    ->parent(config('platform.index'))
                    ->push('Универсальные карточки', route('platform.systems.universal.card.list'))
                    ->push('Создание карточки')
            );

        $router->screen('/universal-card-sections/{cardCategory}/edit', UniversalCardCategoryEditScreen::class)
            ->name('platform.systems.universal.card.edit')
            ->breadcrumbs(
                fn (Trail $trail) => $trail
                    ->parent(config('platform.index'))
                    ->push('Универсальные карточки', route('platform.systems.universal.card.list'))
                    ->push('Редактирование карточки')
            );
    }

    protected function benefits(Router $router): void
    {
        $router->screen('/benefits', BenefitListScreen::class)
            ->name('platform.systems.benefit.list')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Бенефиты'));

        $router->screen('/benefits/create', BenefitEditScreen::class)
            ->name('platform.systems.benefit.create')
            ->breadcrumbs(
                fn (Trail $trail) => $trail
                    ->parent(config('platform.index'))
                    ->push('Бенефиты', route('platform.systems.benefit.list'))
                    ->push('Создание бенефита')
            );

        $router->screen('/benefits/{benefit}/edit', BenefitEditScreen::class)
            ->name('platform.systems.benefit.edit')
            ->breadcrumbs(
                fn (Trail $trail) => $trail
                    ->parent(config('platform.index'))
                    ->push('Бенефиты', route('platform.systems.benefit.list'))
                    ->push('Редактирование бенефита')
            );
    }

    protected function information(Router $router): void
    {
        $router->screen('/information-tabs', InformationTabListScreen::class)
            ->name('platform.systems.information.tab.list')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Справочник табов для информации'));

        $router->screen('/information', InformationListScreen::class)
            ->name('platform.systems.information.list')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Список информационных секций'));

        $router->screen('/information/create', InformationEditScreen::class)
            ->name('platform.systems.information.create')
            ->breadcrumbs(
                fn (Trail $trail) => $trail
                    ->parent(config('platform.index'))
                    ->push('Информационных секции', route('platform.systems.information.list'))
                    ->push('Создание информации')
            );

        $router->screen('/information/{information}/edit', InformationEditScreen::class)
            ->name('platform.systems.information.edit')
            ->breadcrumbs(
                fn (Trail $trail) => $trail
                    ->parent(config('platform.index'))
                    ->push('Информационных секции', route('platform.systems.information.list'))
                    ->push('Редактирование информации')
            );

        $router->screen('/information-item/{informationItem}/edit', InformationItemEditScreen::class)
            ->name('platform.systems.information.item.edit')
            ->breadcrumbs(
                fn (Trail $trail, InformationItem $informationItem) => $trail
                    ->parent(config('platform.index'))
                    ->push('Информационных секции', route('platform.systems.information.list'))
                    ->push('Информация', route('platform.systems.information.edit', ['information' => $informationItem->getAttribute('information_id')]))
                    ->push('Редактирование контента')
            );
    }

    protected function coins(Router $router): void
    {
        $router->screen('/coins', CoinListScreen::class)
            ->name('platform.systems.coin.list')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Монеты'));

        $router->screen('/coins/create', CoinEditScreen::class)
            ->name('platform.systems.coin.create')
            ->breadcrumbs(
                fn (Trail $trail) => $trail
                    ->parent(config('platform.index'))
                    ->push('Монеты', route('platform.systems.coin.list'))
                    ->push('Создание монеты')
            );

        $router->screen('/coins/{coin}/edit', CoinEditScreen::class)
            ->name('platform.systems.coin.edit')
            ->breadcrumbs(
                fn (Trail $trail) => $trail
                    ->parent(config('platform.index'))
                    ->push('Монеты', route('platform.systems.coin.list'))
                    ->push('Редактирование монеты')
            );
    }

    protected function faq(Router $router): void
    {
        $router->screen('/faq-groups', FaqGroupListScreen::class)
            ->name('platform.systems.faq.group.list')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Аккордеоны'));

        $router->screen('/faq-groups/create', FaqGroupEditScreen::class)
            ->name('platform.systems.faq.group.create')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Аккордеоны', route('platform.systems.faq.group.list'))
                ->push('Создание группы аккордеонов'));

        $router->screen('/faq-groups/{group}/edit', FaqGroupEditScreen::class)
            ->name('platform.systems.faq.group.edit')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Аккордеоны', route('platform.systems.faq.group.list'))
                ->push('Редактирование группы аккордеонов'));


        $router->screen('/faq/{faq}/edit', FaqEditScreen::class)
            ->name('platform.systems.faq.edit')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Аккордеоны', route('platform.systems.faq.group.list'))
                ->push('Редактирование группы аккордеонов'));
    }

    protected function shortCode(Router $router): void
    {
        $router->screen('/short-code', ShortCodeListScreen::class)
            ->name('platform.systems.short_code.list')
            ->breadcrumbs(
                fn (Trail $trail) => $trail
                    ->parent(config('platform.index'))
                    ->push('Шорт-коды')
            );

        $router->screen('/short-code/create', ShortCodeEditScreen::class)
            ->name('platform.systems.short_code.create')
            ->breadcrumbs(
                fn (Trail $trail) => $trail
                    ->parent(config('platform.index'))
                    ->push('Шорт-коды', route('platform.systems.short_code.list'))
                    ->push('Создание шорт-кода', route('platform.systems.short_code.create'))
            );

        $router->screen('/short-code/{shortCode}/edit', ShortCodeEditScreen::class)
            ->name('platform.systems.short_code.edit')
            ->breadcrumbs(
                fn (Trail $trail, ShortCode $shortCode) => $trail
                    ->parent(config('platform.index'))
                    ->push('Шорт-коды', route('platform.systems.short_code.list'))
                    ->push('Редактирование шорт-кода', route('platform.systems.short_code.edit', $shortCode))
            );
    }
}
