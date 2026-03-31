<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views\Settings;

use Tech\Page\Builder\Model\PageBuilders\SectionSettings;
use Tech\Page\Builder\Model\PageBuilders\SectionSettingsContract;

final readonly class DocumentListSettings implements SectionSettingsContract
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
        return '';
    }

    public function sectionClasses(bool $useDefaultMt = true): string
    {
        return  $this->settings->sectionClasses($useDefaultMt);
    }

    public function backgroundPrimarySettings(): ?bool
    {
        return (bool)$this->settings->getAdditionalByDot('bg_primary') ?? false;
    }
}
