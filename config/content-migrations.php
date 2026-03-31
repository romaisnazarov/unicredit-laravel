<?php

declare(strict_types=1);

use Tech\Page\Builder\ContentMigrations\PageBuilderMigration;
use Tech\Page\Builder\ContentMigrations\PageBuilderSectionMigration;
use Tech\Page\Builder\ContentMigrations\PageSectionBuilderMenuMigration;
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Model\SeoSettings\SeoSetting;
use Tech\Various\Content\ContentMigrations\PageSectionUniversalCardCategoryCategoryMigration;
use Tech\Page\Builder\Model\SiteDictionaries\SiteDictionary;
use Tech\Page\Builder\Model\Menu\MenuType;
use Tech\Page\Builder\Model\Menu\Menu;
use Tech\Page\Builder\Model\MenuTypePageSectionBuilder;
use Tech\Page\Builder\Model\Settings\Setting;
use Tech\Page\Builder\Model\WarningInfo\WarningInfo;
use Tech\Page\Builder\Model\SiteSectionTypes\SiteSectionType;
use Tech\Page\Builder\ContentMigrations\SiteDictionaryMigration;
use Tech\Page\Builder\ContentMigrations\MenuTypeMigration;
use Tech\Page\Builder\ContentMigrations\MenuMigration;
use Tech\Page\Builder\ContentMigrations\SettingMigration;
use Tech\Page\Builder\ContentMigrations\WarningInfoMigration;
use Tech\Page\Builder\ContentMigrations\SiteSectionTypeMigration;
use Tech\Various\Content\ContentMigrations\SeoSettingMigration;
use Tech\Various\Content\Models\Banners\Banner;
use Tech\Various\Content\Models\Banners\PageSectionBuilderBanner;
use Tech\Various\Content\Models\News\News;
use Tech\Various\Content\Models\News\NewsTag;
use Tech\Various\Content\Models\News\NewsNewsTag;
use Tech\Various\Content\Models\Offers\OfferCategory;
use Tech\Various\Content\Models\Offers\Offer;
use Tech\Various\Content\Models\Documents\Document;
use Tech\Various\Content\Models\Documents\PageSectionBuilderDocument;
use Tech\Various\Content\Models\UniversalCards\UniversalCardSectionCategory;
use Tech\Various\Content\Models\UniversalCards\UniversalCard;
use Tech\Various\Content\Models\UniversalCards\PageSectionBuilderUniversalCardCategory;
use Tech\Various\Content\Models\Benefits\Benefit;
use Tech\Various\Content\Models\Benefits\PageSectionBuilderBenefit;
use Tech\Various\Content\Models\Programs\Program;
use Tech\Various\Content\Models\Programs\ProgramCategories;
use Tech\Various\Content\Models\Programs\PageSectionBuilderProgram;
use Tech\Various\Content\Models\Partner\Partner;
use Tech\Various\Content\Models\Information\Information;
use Tech\Various\Content\Models\Information\InformationTab;
use Tech\Various\Content\Models\Information\InformationTabSort;
use Tech\Various\Content\Models\Information\InformationItem;
use Tech\Various\Content\Models\Information\InformationItemBanner;
use Tech\Various\Content\Models\Information\InformationItemDocument;
use Tech\Various\Content\Models\Information\InformationItemInformation;
use Tech\Various\Content\Models\Information\InformationItemProgram;
use Tech\Various\Content\Models\Information\InformationItemUniversalCardCategory;
use Tech\Various\Content\Models\Benefits\InformationItemBenefit;
use Tech\Various\Content\Models\Information\PageSectionBuilderInformation;
use Tech\Various\Content\Models\Coins\Coin;
use Tech\Various\Content\Models\Faq\FaqGroup;
use Tech\Various\Content\Models\Faq\Faq;
use Tech\Various\Content\Models\Faq\PageSectionBuilderFaqGroup;
use Tech\Various\Content\Models\Programs\PageSectionBuilderProgramCategory;
use Tech\Various\Content\ContentMigrations\BannersMigration;
use Tech\Various\Content\ContentMigrations\PageSectionBuilderBannerMigration;
use Tech\Various\Content\ContentMigrations\NewsMigration;
use Tech\Various\Content\ContentMigrations\NewsTagMigration;
use Tech\Various\Content\ContentMigrations\NewsNewsTagMigration;
use Tech\Various\Content\ContentMigrations\OfferCategoryMigration;
use Tech\Various\Content\ContentMigrations\OfferMigration;
use Tech\Various\Content\ContentMigrations\DocumentMigration;
use Tech\Various\Content\ContentMigrations\PageSectionBuilderDocumentMigration;
use Tech\Various\Content\ContentMigrations\UniversalCardCategoryMigration;
use Tech\Various\Content\ContentMigrations\UniversalCardMigration;
use Tech\Various\Content\ContentMigrations\BenefitMigration;
use Tech\Various\Content\ContentMigrations\PageSectionBuilderBenefitMigration;
use Tech\Various\Content\ContentMigrations\ProgramsMigration;
use Tech\Various\Content\ContentMigrations\ProgramCategoryMigration;
use Tech\Various\Content\ContentMigrations\PageSectionBuilderProgramMigration;
use Tech\Various\Content\ContentMigrations\PartnerMigration;
use Tech\Various\Content\ContentMigrations\InformationMigration;
use Tech\Various\Content\ContentMigrations\InformationTabMigration;
use Tech\Various\Content\ContentMigrations\InformationTabSortMigration;
use Tech\Various\Content\ContentMigrations\InformationItemMigration;
use Tech\Various\Content\ContentMigrations\InformationItemBannerMigration;
use Tech\Various\Content\ContentMigrations\InformationItemDocumentMigration;
use Tech\Various\Content\ContentMigrations\InformationItemInformationMigration;
use Tech\Various\Content\ContentMigrations\InformationItemProgramMigration;
use Tech\Various\Content\ContentMigrations\InformationItemUniversalCardCategoryMigration;
use Tech\Various\Content\ContentMigrations\InformationItemBenefitMigration;
use Tech\Various\Content\ContentMigrations\PageSectionBuilderInformationMigration;
use Tech\Various\Content\ContentMigrations\CoinMigration;
use Tech\Various\Content\ContentMigrations\FaqGroupMigration;
use Tech\Various\Content\ContentMigrations\FaqMigration;
use Tech\Various\Content\ContentMigrations\PageSectionBuilderFaqGroupMigration;
use Tech\Various\Content\ContentMigrations\PageSectionBuilderProgramCategoryMigration;
use Tech\Atm\Office\Model\Attribute;
use Tech\Atm\Office\Model\AttributeValue;
use Tech\Atm\Office\Model\Import;
use Tech\Atm\Office\Model\SegmentTime;
use Tech\Atm\Office\Model\LocationSchedule;
use Tech\Atm\Office\Model\LocationScheduleItem;
use Tech\Atm\Office\Model\LocationScheduleLabel;
use Tech\Atm\Office\ContentMigrations\AttributeMigration;
use Tech\Atm\Office\ContentMigrations\AttributeValueMigration;
use Tech\Atm\Office\ContentMigrations\ImportMigration;
use Tech\Atm\Office\ContentMigrations\SegmentTimeMigration;
use Tech\Atm\Office\ContentMigrations\LocationScheduleMigration;
use Tech\Atm\Office\ContentMigrations\LocationScheduleItemMigration;
use Tech\Atm\Office\ContentMigrations\LocationScheduleLabelMigration;

return [
    'models' => [
        /**
         * TODO: Attention
         * Порядок моделей имеет значение! Миграции создаются в порядке указанном здесь.
         * Сначала должны идти независимые модели, затем зависимости.
         * */
        // ==================== Без внешних ключей ====================
        SiteSectionType::class => SiteSectionTypeMigration::class,
        PageBuilder::class => PageBuilderMigration::class,
        PageSectionBuilder::class => PageBuilderSectionMigration::class,
        SiteDictionary::class => SiteDictionaryMigration::class,
        MenuType::class => MenuTypeMigration::class,
        Setting::class => SettingMigration::class,
        WarningInfo::class => WarningInfoMigration::class,
        Banner::class => BannersMigration::class,
        News::class => NewsMigration::class,
        NewsTag::class => NewsTagMigration::class,
        Document::class => DocumentMigration::class,
        UniversalCardSectionCategory::class => UniversalCardCategoryMigration::class,
        Benefit::class => BenefitMigration::class,
        ProgramCategories::class => ProgramCategoryMigration::class,
        Partner::class => PartnerMigration::class,
        Information::class => InformationMigration::class,
        InformationTab::class => InformationTabMigration::class,
        Coin::class => CoinMigration::class,
        FaqGroup::class => FaqGroupMigration::class,
        Attribute::class => AttributeMigration::class,
        Import::class => ImportMigration::class,
        LocationSchedule::class => LocationScheduleMigration::class,

        // ==================== С внешними ключами ====================
        OfferCategory::class => OfferCategoryMigration::class,
        Offer::class => OfferMigration::class,
        InformationItem::class => InformationItemMigration::class,
        Menu::class => MenuMigration::class,
        UniversalCard::class => UniversalCardMigration::class,
        Program::class => ProgramsMigration::class,
        Faq::class => FaqMigration::class,
        AttributeValue::class => AttributeValueMigration::class,
        SeoSetting::class => SeoSettingMigration::class,

        // ==================== PIVOT-модели (связи между сущностями) ====================
        MenuTypePageSectionBuilder::class => PageSectionBuilderMenuMigration::class,
        PageSectionBuilderBanner::class => PageSectionBuilderBannerMigration::class,
        NewsNewsTag::class => NewsNewsTagMigration::class,
        PageSectionBuilderDocument::class => PageSectionBuilderDocumentMigration::class,
        PageSectionBuilderUniversalCardCategory::class => PageSectionUniversalCardCategoryCategoryMigration::class,
        PageSectionBuilderBenefit::class => PageSectionBuilderBenefitMigration::class,
        PageSectionBuilderProgram::class => PageSectionBuilderProgramMigration::class,
        InformationItemBenefit::class => InformationItemBenefitMigration::class,
        PageSectionBuilderInformation::class => PageSectionBuilderInformationMigration::class,
        PageSectionBuilderFaqGroup::class => PageSectionBuilderFaqGroupMigration::class,
        PageSectionBuilderProgramCategory::class => PageSectionBuilderProgramCategoryMigration::class,
        InformationTabSort::class => InformationTabSortMigration::class,
        InformationItemBanner::class => InformationItemBannerMigration::class,
        InformationItemDocument::class => InformationItemDocumentMigration::class,
        InformationItemInformation::class => InformationItemInformationMigration::class,
        InformationItemProgram::class => InformationItemProgramMigration::class,
        InformationItemUniversalCardCategory::class => InformationItemUniversalCardCategoryMigration::class,
        LocationScheduleLabel::class => LocationScheduleLabelMigration::class,
        SegmentTime::class => SegmentTimeMigration::class,
        LocationScheduleItem::class => LocationScheduleItemMigration::class,
    ],
    'primary_keys' => [
        MenuTypePageSectionBuilder::class => 'page_section_builder_id',
    ]
];
