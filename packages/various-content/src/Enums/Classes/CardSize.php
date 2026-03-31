<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\Classes;

enum CardSize: int
{
    case ONE = 1;
    case TWO = 2;
    case THREE = 3;
    case FOUR = 4;

    public function class(?BreakpointType $type = null): string
    {
        if ($type !== BreakpointType::XS) {
            $columnClass = match ($this) {
                self::ONE => 'col-12',
                self::TWO => 'col-6',
                self::THREE => 'col-4',
                self::FOUR => 'col-3',
            };
        } else {
            $columnClass = 'col-3';
        }

        return $columnClass;
    }

    /**
     * @return array<string, int>
     */
    public static function titleByClass(bool $isXs = false): array
    {
        $breakpoint = $isXs ? BreakpointType::XS : null;
        $cases = $isXs ? [self::ONE] : self::cases();
        $result = [];
        foreach ($cases as $case) {
            $result[$case->class($breakpoint)] = $case->value;
        }

        return $result;
    }

    public function title(): string
    {
        return match ($this) {
            self::ONE => 'Одна колонка',
            self::TWO => 'Две колонки',
            self::THREE => 'Три колонки',
            self::FOUR => 'Четыре колонки',
        };
    }
}
