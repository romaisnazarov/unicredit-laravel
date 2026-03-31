<?php

declare(strict_types=1);

namespace Tech\MainKernel\Traits;

use ValueError;

trait EnumTrait
{
    /**
     * @return array<int, value-of<self::*>>
     */
    public static function values(): array
    {
        return array_map(static fn (self $case) => $case->value, self::cases());
    }

    /**
     * @return array<int, string>
     */
    public static function names(): array
    {
        return array_map(static fn ($case) => $case->name, self::cases());
    }

    /**
     * @return array<value-of<self::*>|string, string>
     */
    public static function toArray(): array
    {
        return array_combine(self::values(), self::names());
    }

    public static function fromName(string $name): self
    {
        foreach (self::cases() as $status) {
            if ($name === $status->name) {
                return $status;
            }
        }
        throw new ValueError("{$name} is not a valid backing value for enum ".self::class);
    }

    public static function tryFromName(string $name): ?self
    {
        try {
            return self::fromName($name);
        } catch (ValueError) {
            return null;
        }
    }
}
