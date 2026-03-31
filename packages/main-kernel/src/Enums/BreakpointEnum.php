<?php

declare(strict_types=1);

namespace Tech\MainKernel\Enums;

use LogicException;
use Tech\MainKernel\Traits\EnumTrait;

enum BreakpointEnum: int
{
    use EnumTrait;

    case XS = 1024;
    case LG = 1919;
    case XXL = 0;

    public static function isDefaultByName(string $name): bool
    {
        return self::default()->name === $name;
    }

    public static function default(): self
    {
        foreach (self::cases() as $case) {
            if ($case->value === 0) {
                return $case;
            }
        }

        throw new LogicException('Default breakpoint not found');
    }

    public function lowerName(): string
    {
        return mb_strtolower($this->name);
    }

    public function title(): string
    {
        return match ($this) {
            self::XXL => sprintf('Большое (%s) >=%d', $this->lowerName(), self::LG->value + 1),
            self::LG => sprintf('Среднее (%s) %d-%d', $this->lowerName(), self::XS->value + 1, self::LG->value),
            self::XS => sprintf('Маленькое (%s) <=%d', $this->lowerName(), self::XS->value),
        };
    }
}
