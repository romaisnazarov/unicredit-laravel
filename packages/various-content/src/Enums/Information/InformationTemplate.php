<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\Information;

enum InformationTemplate: string
{
    case LIGHT = 'light';

    case GRAY = 'gray';
    case VERTICAL = 'vertical';
    case PROGRAMS = 'programs';
    case ACCORDEON = 'accordeon';
    case ACCORDEON_WIDE = 'accordeon_wide';
    case ONE_TAB = 'one-tab';
    case GRAY_ONE_TAB = 'gray-one-tab';

    public function template(): string
    {
        return match ($this) {
            self::LIGHT => 'various-content::components.information.base',
            self::ACCORDEON => 'various-content::components.information.accordeon',
            self::ACCORDEON_WIDE => 'various-content::components.information.accordeon_wide',
            self::GRAY => 'various-content::components.information.gray',
            self::VERTICAL => 'various-content::components.information.vertical',
            self::PROGRAMS => 'various-content::components.information.programs',
            self::ONE_TAB => 'various-content::components.information.one-tab',
            self::GRAY_ONE_TAB => 'various-content::components.information.gray-one-tab',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::LIGHT => 'На белом фоне',
            self::GRAY => 'На сером фоне',
            self::VERTICAL => 'Вертикальный',
            self::PROGRAMS => 'Программы',
            self::ACCORDEON => 'Аккордеон',
            self::ACCORDEON_WIDE => 'Аккордеон широкий',
            self::ONE_TAB => 'Один таб',
            self::GRAY_ONE_TAB => 'Один таб на сером фоне',
        };
    }
}
