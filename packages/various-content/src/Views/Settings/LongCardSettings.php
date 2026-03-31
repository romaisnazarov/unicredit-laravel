<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views\Settings;

use Tech\Page\Builder\Model\PageBuilders\SectionSettings;
use Tech\Various\Content\Enums\LongCardImagePosition\LongCardImagePositionMobileTemplate;
use Tech\Various\Content\Enums\LongCardImagePosition\LongCardImagePositionSmTemplate;
use Tech\Various\Content\Enums\LongCardImagePosition\LongCardImagePositionTemplate;
use Tech\Various\Content\Enums\LongCardImageTemplate;

final readonly class LongCardSettings
{
    public function __construct(
        private SectionSettings $settings,
    ) {
    }

    public function longCardImagePosition(): LongCardImagePositionTemplate
    {
        $imagePosition = $this->settings->getAdditionalByDot('long_card.image_position');

        if (
            !is_string($imagePosition)
            || (($imagePositionEnum = LongCardImagePositionTemplate::tryFrom($imagePosition)) === null)) {
            return LongCardImagePositionTemplate::RIGHT;
        }

        return $imagePositionEnum;
    }

    public function longCardImagePositionSm(): LongCardImagePositionSmTemplate
    {
        $position = $this->settings->getAdditionalByDot('long_card.image_position_sm');

        if (
            !is_string($position)
            || (($positionEnum = LongCardImagePositionSmTemplate::tryFrom($position)) === null)) {
            return LongCardImagePositionSmTemplate::TOP;
        }

        return $positionEnum;
    }

    public function longCardImagePositionMobile(): LongCardImagePositionMobileTemplate
    {
        $position = $this->settings->getAdditionalByDot('long_card.image_position_mobile');

        if (
            !is_string($position)
            || (($positionEnum = LongCardImagePositionMobileTemplate::tryFrom($position)) === null)) {
            return LongCardImagePositionMobileTemplate::TOP;
        }

        return $positionEnum;
    }

    public function longCardImageTemplate(): string
    {
        $imageTemplate = $this->settings->getAdditionalByDot('long_card.image_template');

        return LongCardImageTemplate::templateFromContentOrDefault($imageTemplate);
    }
}
