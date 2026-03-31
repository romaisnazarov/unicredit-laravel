<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\BenefitUniversalCards;

enum BenefitUniversalCardTemplate: string
{
    case CARD_BOTTOM = 'card_bottom';
    case CARD_LEFT = 'card_left';
    case CARD_RIGHT = 'card_right';

    public function template(): string
    {
        return match ($this) {
            self::CARD_BOTTOM => 'various-content::components.benefit-and-universal-cards.base',
            self::CARD_LEFT => 'various-content::components.benefit-and-universal-cards.cards_left',
            self::CARD_RIGHT => 'various-content::components.benefit-and-universal-cards.cards_right',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::CARD_BOTTOM => 'Карточки снизу',
            self::CARD_LEFT => 'Карточки слева',
            self::CARD_RIGHT => 'Карточки справа',
        };
    }
}
