<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\Classes;

enum BreakpointType: string
{
    case XXL = 'xxl';
    case XS = 'xs';
    case SM = 'sm';
    case MD = 'md';
    case LG = 'lg';

    public function title(): string
    {
        return match ($this) {
            self::XXL => 'Максимальный',
            self::LG => 'Большой',
            self::MD => 'Средний',
            self::SM => 'Маленький',
            self::XS => 'Самый маленький',
        };
    }

    public function optionsTitle(string $baseTitle): string
    {
        if ($this->isDefault()) {
            return $baseTitle;
        }

        return sprintf('%s (%s - %s)', $baseTitle, $this->title(), $this->value);
    }

    public function withPrefix(): string
    {
        if ($this === self::XXL) {
            return '';
        }

        return sprintf('@%s', $this->value);
    }

    public function isDefault(): bool
    {
        return $this === self::XXL;
    }
}
