<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\Information;

enum InformationItemTextListTemplate: string
{
    case TEXT_LIST_MAIN = 'main';
    case TEXT_LIST_ROW = 'row';

    case TEXT_LIST_BANK_BRANCH = 'bank_branch';

    case TEXT_LIST_DISCLAIMER = 'disclaimer';

    public function template(): string
    {
        return match ($this) {
            self::TEXT_LIST_MAIN => 'various-content::chunks.information.types.text-list',
            self::TEXT_LIST_ROW => 'various-content::chunks.information.types.text-list-row',
            self::TEXT_LIST_BANK_BRANCH => 'various-content::chunks.information.types.text-list-bank-branch',
            self::TEXT_LIST_DISCLAIMER => 'various-content::chunks.information.types.text-list-disclaimer',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::TEXT_LIST_MAIN => 'Список основной',
            self::TEXT_LIST_ROW => 'Список строкой',
            self::TEXT_LIST_BANK_BRANCH => 'Список bank branch',
            self::TEXT_LIST_DISCLAIMER => 'Список дисклеймер '
        };
    }
}
