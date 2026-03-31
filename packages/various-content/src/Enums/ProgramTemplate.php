<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums;

enum ProgramTemplate: string
{
    case BASE = 'base';

    public function template(): string
    {
        return match ($this) {
            self::BASE => 'various-content::components.program-list.base',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::BASE => 'По умолчанию',
        };
    }
}
