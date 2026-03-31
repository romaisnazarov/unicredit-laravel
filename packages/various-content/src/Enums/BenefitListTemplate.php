<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums;

enum BenefitListTemplate: string
{
    case DEFAULT = 'default';
    case NUMBERED = 'numbered';

    public function template(): string
    {
        return match ($this) {
            self::DEFAULT => 'various-content::chunks.benefit.list.benefits-list',
            self::NUMBERED => 'various-content::chunks.benefit.list.benefits-numbered-list',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::DEFAULT => 'Базовый',
            self::NUMBERED => 'Номерной список'
        };
    }

    public function isNotNumbered(): bool
    {
        return $this !== self::NUMBERED;
    }
}
