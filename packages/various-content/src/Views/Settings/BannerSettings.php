<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views\Settings;

use Tech\Page\Builder\Model\PageBuilders\SectionSettings;
use Tech\Page\Builder\Model\PageBuilders\SectionSettingsContract;
use Tech\Various\Content\Enums\Banners\BannerHeroTypeTemplate;
use Tech\Various\Content\Enums\Banners\BannerSizeTemplate;

final readonly class BannerSettings implements SectionSettingsContract
{
    public function __construct(
        private SectionSettings $settings,
        private ?string $pageId = null,
    ) {
    }

    public function isHidden(): bool
    {
        return $this->settings->isHidden();
    }

    //todo: в чем разница с isHidden()?
    public function original(): bool
    {
        return $this->settings->isHidden();
    }

    private function sectionsWithoutMt(): array
    {
        $result = $this->settings->getAdditionalByDot('pages_for_without_mt');

        if (!is_array($result)) {
            return [];
        }

        return $result;
    }

    public function headRowClasses(): string
    {
        return $this->settings->getClassesByDot('head.row');
    }

    public function sectionClasses(bool $useDefaultMt = true): string
    {
        return $this->pageId !== null && in_array($this->pageId, $this->sectionsWithoutMt(), true)
            ? ''
            : $this->settings->sectionClasses($useDefaultMt);
    }

    public function getCountColumns(): ?int
    {
        $countColumns = $this->settings->getOriginalByDot('count_columns');

        if (!is_numeric($countColumns)) {
            return 3;
        }

        return (int) $countColumns;
    }

    public function bannerSize(): ?BannerSizeTemplate
    {
        $size = $this->settings->getAdditionalByDot('size');

        return $size
            ? BannerSizeTemplate::tryFrom($size)
            : BannerSizeTemplate::DEFAULT;
    }

    public function getBannerSize(): ?string
    {
        return $this->settings->getAdditionalByDot('size');
    }

    public function isBannerLongXs(): bool
    {
        return (bool)$this->settings->getAdditionalByDot('card_banner_long') ?? false;
    }

    public function heroTypeTemplate(): string
    {
        $heroType = $this->settings->getAdditionalByDot('hero_type');

        if ($heroType === null) {
            return BannerHeroTypeTemplate::HERO_H1->template();
        }

        return BannerHeroTypeTemplate::tryFrom($heroType)->template();
    }
}
