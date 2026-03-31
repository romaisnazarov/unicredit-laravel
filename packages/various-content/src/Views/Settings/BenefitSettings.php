<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views\Settings;

use Tech\Page\Builder\Model\PageBuilders\SectionSettings;
use Tech\Various\Content\Enums\LongCardImagePosition\LongCardImagePositionTemplate;

final readonly class BenefitSettings
{
    public function __construct(
        private SectionSettings $settings,
    ) {
    }

    public function isHidden(): bool
    {
        return $this->settings->isHidden();
    }

    public function sectionClasses(bool $useDefaultMt = true): string
    {
        return $this->settings->sectionClasses($useDefaultMt);
    }

    public function longCardImagePosition(): LongCardImagePositionTemplate
    {
        return new LongCardSettings($this->settings)->longCardImagePosition();
    }
}
