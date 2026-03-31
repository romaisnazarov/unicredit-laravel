<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views\Settings;

use Tech\Page\Builder\Model\PageBuilders\SectionSettings;
use Tech\Page\Builder\Model\PageBuilders\SectionSettingsContract;
use Tech\Various\Content\Enums\LongCardImagePosition\LongCardImagePositionMobileTemplate;
use Tech\Various\Content\Enums\LongCardImagePosition\LongCardImagePositionSmTemplate;
use Tech\Various\Content\Enums\Universal\UniversalCardItemTemplate;
use Tech\Various\Content\Enums\LongCardImagePosition\LongCardImagePositionTemplate;
use Tech\Various\Content\Enums\Universal\UniversalCardTypeTemplate;

final readonly class LongCardAndUniversalCardsSettings implements SectionSettingsContract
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

    public function bodyCardsCardClasses(): string
    {
        return $this->settings->getClassesByDot('body.u-cards.card');
    }

    public function bodyCardTemplate(): string
    {
        $cardTemplate = $this->settings->getAdditionalByDot('card_template');

        if (!is_string($cardTemplate)) {
            return UniversalCardItemTemplate::GRAY->value;
        }

        return $this->settings->getAdditionalByDot('card_template');
    }

    public function templateByBodyCardType(): ?string
    {
        $cardType = $this->settings->getAdditionalByDot('card_type');

        $template = $cardType
            ? UniversalCardTypeTemplate::tryFrom($cardType)
            : UniversalCardTypeTemplate::GRID;

        return $template?->template();
    }

    public function longCardWithTitleAndText(): bool
    {
        return (bool)$this->settings->getAdditionalByDot('long_card.with_title_text') ?? false;
    }

    public function longCardImagePosition(): LongCardImagePositionTemplate
    {
        return new LongCardSettings($this->settings)->longCardImagePosition();
    }

    public function longCardImagePositionSm(): LongCardImagePositionSmTemplate
    {
        return new LongCardSettings($this->settings)->longCardImagePositionSm();
    }

    public function longCardImagePositionMobile(): LongCardImagePositionMobileTemplate
    {
        return new LongCardSettings($this->settings)->longCardImagePositionMobile();
    }

    public function longCardImageTemplate(): string
    {
        return new LongCardSettings($this->settings)->longCardImageTemplate();
    }
}
