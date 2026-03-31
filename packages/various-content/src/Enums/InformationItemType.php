<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums;

use Tech\Various\Content\Services\Information\Types\AccordionType;
use Tech\Various\Content\Services\Information\Types\BannerType;
use Tech\Various\Content\Services\Information\Types\BenefitType;
use Tech\Various\Content\Services\Information\Types\BoldTextType;
use Tech\Various\Content\Services\Information\Types\ButtonType;
use Tech\Various\Content\Services\Information\Types\CashbackType;
use Tech\Various\Content\Services\Information\Types\CharAndLegendType;
use Tech\Various\Content\Services\Information\Types\DocumentType;
use Tech\Various\Content\Services\Information\Types\EditorType;
use Tech\Various\Content\Services\Information\Types\HtmlTableType;
use Tech\Various\Content\Services\Information\Types\IconTitleTextType;
use Tech\Various\Content\Services\Information\Types\InformationType;
use Tech\Various\Content\Services\Information\Types\NoteType;
use Tech\Various\Content\Services\Information\Types\PictureType;
use Tech\Various\Content\Services\Information\Types\PosterType;
use Tech\Various\Content\Services\Information\Types\ProgramType;
use Tech\Various\Content\Services\Information\Types\TextListType;
use Tech\Various\Content\Services\Information\Types\TextType;
use Tech\Various\Content\Services\Information\Types\TitleTextType;
use Tech\Various\Content\Services\Information\Types\StepType;
use Tech\Various\Content\Services\Information\Types\TwoPictureCardsType;
use Tech\Various\Content\Services\Information\Types\UniversalCardCategoryType;

enum InformationItemType: string
{
    case TITLE = 'title';
    case TEXT = 'text';
    case BOLD_TEXT = 'bold_text';
    case ICON_TITLE_TEXT = 'icon_title_text';
    case ACCORDION = 'accordion';
    case TEXT_LIST = 'text_list';
    case BUTTON = 'button';
    case DOCUMENT = 'document';
    case BANNER = 'banner';
    case PROGRAM = 'program';
    case UNIVERSAL_CARD = 'universal_card';
    case HTML_TABLE = 'html_table';
    case STEP = 'step';
    case TWO_PICTURE_CARDS = 'two_picture_cards';
    case CHAR = 'char';
    case INFORMATION = 'information';
    case PICTURE = 'picture';
    case POSTER = 'poster';
    case BENEFIT = 'benefit';
    case CASHBACK = 'cashback';
    case EDITOR = 'editor';
    case NOTE = 'note';

    public function name(): string
    {
        return match ($this) {
            self::TITLE => __('Заголовок'),
            self::TEXT => __('Текст'),
            self::BOLD_TEXT => __('Жирный текст'),
            self::ICON_TITLE_TEXT => __('Текст с иконкой'),
            self::ACCORDION => __('Аккордеон'),
            self::TEXT_LIST => __('Текстовый список'),
            self::BUTTON => __('Кнопка'),
            self::BANNER => __('Баннер'),
            self::DOCUMENT => __('Документы'),
            self::HTML_TABLE => __('Html таблица'),
            self::STEP => __('Шаг (карточка с изображением)'),
            self::TWO_PICTURE_CARDS => __('Две карточки с изображением'),
            self::PROGRAM => __('Программы'),
            self::UNIVERSAL_CARD => __('Универсальные карточки'),
            self::CHAR => __('График'),
            self::INFORMATION => __('Информационный блок'),
            self::POSTER => __('Постер'),
            self::PICTURE => __('Изображение'),
            self::BENEFIT => __('Бенефит'),
            self::CASHBACK => __('Кэшбек'),
            self::EDITOR => __('Визуальный редактор'),
            self::NOTE => __('Внимание')
        };
    }

    public function typeClass(): string
    {
        return match ($this) {
            self::TITLE => TitleTextType::class,
            self::TEXT => TextType::class,
            self::BOLD_TEXT => BoldTextType::class,
            self::ICON_TITLE_TEXT => IconTitleTextType::class,
            self::ACCORDION => AccordionType::class,
            self::TEXT_LIST => TextListType::class,
            self::BUTTON => ButtonType::class,
            self::BANNER => BannerType::class,
            self::DOCUMENT => DocumentType::class,
            self::HTML_TABLE => HtmlTableType::class,
            self::STEP => StepType::class,
            self::TWO_PICTURE_CARDS => TwoPictureCardsType::class,
            self::INFORMATION => InformationType::class,
            self::PROGRAM => ProgramType::class,
            self::UNIVERSAL_CARD => UniversalCardCategoryType::class,
            self::CHAR => CharAndLegendType::class,
            self::POSTER => PosterType::class,
            self::PICTURE => PictureType::class,
            self::BENEFIT => BenefitType::class,
            self::CASHBACK => CashbackType::class,
            self::EDITOR => EditorType::class,
            self::NOTE => NoteType::class,
        };
    }
}
