<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\Universal;

enum UniversalCardsSectionColor: string
{
    case WHITE = 'white';
    case GRAY = 'gray';

    public function name(): string
    {
        return match ($this) {
            self::WHITE => 'Белый',
            self::GRAY => 'Серый',
        };
    }
}
