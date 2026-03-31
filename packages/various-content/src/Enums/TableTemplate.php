<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums;

enum TableTemplate: string
{
    case MAIN = 'simple_table';
    case HTML = 'html_table';

    public function template(): string
    {
        return match ($this) {
            self::MAIN => 'various-content::components.table.base',
            self::HTML => 'various-content::components.table.html',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::MAIN => 'Основной, Простая таблица',
            self::HTML => 'Сырой HTML',
        };
    }
}
