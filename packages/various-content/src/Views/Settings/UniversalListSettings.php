<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views\Settings;

use Tech\Page\Builder\Model\PageBuilders\SectionSettings;
use Tech\Page\Builder\Model\PageBuilders\SectionSettingsContract;
use Tech\Various\Content\Enums\Universal\UniversalCardItemTemplate;

final readonly class UniversalListSettings implements SectionSettingsContract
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

    public function bodyRowClasses(): string
    {
        return $this->settings->getClassesByDot('body.row');
    }

    public function bodyColClasses(): string
    {
        return $this->settings->getClassesByDot('body.col');
    }

    public function cardClasses(): string
    {
        return $this->settings->getClassesByDot('body.card');
    }

    public function cardPaddingClasses(): string
    {
        return $this->settings->getClassesByDot('body.card_padding');
    }

    public function cardTemplate(): string
    {
        $cardTemplate = $this->settings->getAdditionalByDot('card_template');

        if (!is_string($cardTemplate)) {
            return UniversalCardItemTemplate::GRAY->value;
        }
        return $cardTemplate;
    }

    public function cardTitlePosition(): bool
    {
        return (bool)$this->settings->getAdditionalByDot('title_position_bottom') ?? false;
    }

    public function sectionColor(): string
    {
        $template = $this->settings->getAdditionalByDot('section_color');

        if (!is_string($template)) {
            return '';
        }
        return $template;
    }

    public function getButtonClasses(): string
    {
        return $this->settings->getClassesByDot('body.button');
    }

    public static function replaceColClassesByOffset(string $colClasses, string $offsetsClasses): string
    {
        //todo: зачем нужно?
        $offsetsClassesAr = explode(' ', $offsetsClasses);

        foreach ($offsetsClassesAr as $offsetClass) {
            $offsetClassParts = self::getOffsetNumberAnsBreakpoint($offsetClass);

            if ($offsetClassParts === null) {
                continue;
            }

            $colClasses = self::updateColClasses($colClasses, $offsetClassParts);
        }

        return $colClasses;
    }

    private static function getOffsetNumberAnsBreakpoint(string $offsetClass): ?array
    {
        $pattern = '/offset-(\d+)@(\w+)/';
        if (preg_match($pattern, $offsetClass, $matches)) {
            return [
                'number' => (int) $matches[1],
                'breakpoint' => $matches[2]
            ];
        }

        return null;
    }

    private static function updateColClasses(string $inputString, array $config)
    {
        // Получаем значения из конфигурации
        $number = $config['number'];
        $breakpoint = $config['breakpoint'];

        // Находим класс с нужным брейкпоинтом
        preg_match("/col-(\\d+)@".$breakpoint."/", $inputString, $match);

        if (!empty($match)) {
            // Вычисляем новое значение
            $newValue = max(1, (int) $match[1] - $number);

            // Заменяем старый класс на новый
            $pattern = "/col-".$match[1]."@".$breakpoint."/";
            $replacement = "col-".$newValue."@".$breakpoint;

            return preg_replace($pattern, $replacement, $inputString);
        }

        return $inputString;
    }
}
