<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views\Settings;

use Tech\Page\Builder\Model\PageBuilders\SectionSettings;
use Tech\Page\Builder\Model\PageBuilders\SectionSettingsContract;

final readonly class BenefitAndUniversalCardsSettings implements SectionSettingsContract
{
    public function __construct(
        private SectionSettings $settings,
    ) {
    }

    public function isHidden(): bool
    {
        return $this->settings->isHidden();
    }

    public function headRowClasses(): string
    {
        return $this->settings->getClassesByDot('head.row');
    }

    public function bodyCardsRowClasses(): string
    {
        return $this->settings->getClassesByDot('body.u-cards.row');
    }

    public function bodyCardsColClasses(): string
    {
        return $this->settings->getClassesByDot('body.u-cards.col');
    }
}
