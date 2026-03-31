<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums;

enum ProgramListTemplate: string
{
    case MAIN = 'program_base';
    case PROGRAM_HORIZONTAL = 'program_horizontal';

    public function template(): string
    {
        return match ($this) {
            self::MAIN => 'various-content::components.program-list.base',
            self::PROGRAM_HORIZONTAL => 'various-content::components.program-list.horizontal',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::MAIN => 'Программы вертикальным списком ',
            self::PROGRAM_HORIZONTAL => 'Программы горизонтальным списком',
        };
    }
}
