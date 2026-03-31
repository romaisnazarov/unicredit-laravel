<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\Information;

enum InformationTabTemplate: string
{
    case MAIN = 'main';
    case FOR_115_PAGE = 'for_115_page';
    case PROGRAMS = 'programs';
    case CARD_ROWS = 'card_rows';
    case DATA = 'data';
    case STEPS_LIST = 'steps_list';
    case GROUPED_CONTENT = 'grouped_content';

    public function template(): string
    {
        return match ($this) {
            self::MAIN => 'various-content::chunks.information.tabs.base',
            self::FOR_115_PAGE => 'various-content::chunks.information.tabs.115_documents',
            self::PROGRAMS => 'various-content::chunks.information.tabs.programs',
            self::STEPS_LIST => 'various-content::chunks.information.tabs.steps_list',
            self::CARD_ROWS => 'various-content::chunks.information.tabs.card_rows',
            self::DATA => 'various-content::chunks.information.tabs.data',
            self::GROUPED_CONTENT => 'various-content::chunks.information.tabs.grouped_content',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::MAIN => 'Основной',
            self::FOR_115_PAGE => 'Для таба документов на странице Карта 115',
            self::PROGRAMS => 'Для таба программ',
            self::STEPS_LIST => 'Для таба с шагами',
            self::CARD_ROWS => 'Строками',
            self::DATA => 'Сложный конструктор с секциями',
            self::GROUPED_CONTENT => 'Комплексный блок с контентом',
        };
    }
}
