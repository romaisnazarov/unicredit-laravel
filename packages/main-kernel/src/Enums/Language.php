<?php

declare(strict_types=1);

namespace Tech\MainKernel\Enums;

enum Language: string
{
    case LANG_RU = 'ru';
    case LANG_EN = 'en';

    public function name(): string
    {
        return match ($this) {
            self::LANG_RU => 'Русский',
            self::LANG_EN => 'English'
        };
    }

    public function publicName(): string
    {
        return match ($this) {
            self::LANG_RU => 'Ru',
            self::LANG_EN => 'En'
        };
    }

    public function seoName(): string
    {
        return match ($this) {
            self::LANG_RU => 'ru-RU',
            self::LANG_EN => 'en-US'
        };
    }

    public static function isDefault(string $value): bool
    {
        return self::tryFrom($value) === self::LANG_RU;
    }
}
