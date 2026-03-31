<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\Information;

enum InformationItemTemplate: string
{
    case INFORMATION_BASE = 'information_base';
    case INFORMATION_TWO_COLUMNS = 'information_two_columns';
    case INFORMATION_TWO_COLUMNS_TOP = 'information_two_columns_top';
    case INFORMATION_BASE_VERTICAL = 'information_base_vertical';
    case INFORMATION_ACCORDION = 'information_accordion';

    public function template(): string
    {
        return match ($this) {
            self::INFORMATION_BASE => 'various-content::chunks.information.types.informationItem.tab_container',
            self::INFORMATION_TWO_COLUMNS => 'various-content::chunks.information.types.informationItem.two_columns',
            self::INFORMATION_TWO_COLUMNS_TOP => 'various-content::chunks.information.types.informationItem.two_columns_top',
            self::INFORMATION_BASE_VERTICAL => 'various-content::chunks.information.types.informationItem.tab_vertical_container',
            self::INFORMATION_ACCORDION => 'various-content::chunks.information.types.informationItem.accordion_container',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::INFORMATION_BASE => 'Информационный блок базовый',
            self::INFORMATION_TWO_COLUMNS => 'Две колонки (Заголовок + контент)',
            self::INFORMATION_TWO_COLUMNS_TOP => 'Две колонки (Заголовок + контент верхний)',
            self::INFORMATION_BASE_VERTICAL => 'Информационный блок вертикальные табы базовый',
            self::INFORMATION_ACCORDION => 'Информационный блок аккордеоном',
        };
    }
}
