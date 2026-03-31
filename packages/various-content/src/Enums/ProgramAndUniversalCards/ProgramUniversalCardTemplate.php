<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\ProgramAndUniversalCards;

enum ProgramUniversalCardTemplate: string
{
    case CARD_BOTTOM = 'card_bottom';

    public function template(): string
    {
        return match ($this) {
            self::CARD_BOTTOM => 'various-content::components.program-and-universal-cards.base',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::CARD_BOTTOM => 'Карточки снизу',
        };
    }
}
