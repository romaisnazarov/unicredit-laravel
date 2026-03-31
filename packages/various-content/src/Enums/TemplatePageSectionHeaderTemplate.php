<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums;

enum TemplatePageSectionHeaderTemplate: string
{
    case MAIN = 'main';
    case UNICREDIT = 'unicredit';
    case AIC = 'aic';

    public function template(): string
    {
        return match ($this) {
            self::MAIN => 'various-content::components.section-headers.base',
            self::UNICREDIT => 'various-content::components.section-headers.unicredit',
            self::AIC => 'various-content::components.section-headers.aic',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::MAIN => 'Стандартный',
            self::AIC => 'AIC',
            self::UNICREDIT => 'UNICREDIT',
        };
    }
}
