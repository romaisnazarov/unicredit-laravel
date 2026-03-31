<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\Universal;

enum UniversalCardItemTemplate: string
{
    case GRAY = 'gray';
    case WHITE = 'white';
    case TRANSPARENT = 'transparent';
    case WITH_IMAGE = 'with_image';
    case SIMPLE_CARD_TEXT = 'simple_card_text';

    public function name(): string
    {
        return match ($this) {
            self::GRAY => 'Серая подложка',
            self::WHITE => 'Белая подложка',
            self::TRANSPARENT => 'Без подложки',
            self::WITH_IMAGE => 'С изображением',
            self::SIMPLE_CARD_TEXT => 'Без подложки простые карточки',
        };
    }
}
