<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\Universal;

enum UniversalCardTypeTemplate: string
{
    case COLUMN = 'column';
    case GRID = 'grid';
    case LIST = 'list';
    case SERVICES = 'services';

    public function name(): string
    {
        return match ($this) {
            self::COLUMN => 'Столбцы',
            self::GRID => 'Сетка',
            self::LIST => 'Список',
            self::SERVICES => 'Сервисы',
        };
    }
    public function template(): string
    {
        return match ($this) {
            self::COLUMN => 'various-content::chunks.universal.column',
            self::GRID => 'various-content::chunks.universal.grid',
            self::LIST => 'various-content::chunks.universal.list',
            self::SERVICES => 'various-content::chunks.universal.services',
        };
    }
}
