<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums;

enum TitleTextTemplate: string
{
    case MAIN = 'base_title';
    case SECTION = 'section_title';

    public static function default(): self
    {
        return self::MAIN;
    }

    public function template(): string
    {
        return match ($this) {
            self::MAIN => 'various-content::chunks.information.types.title-text',
            self::SECTION => 'various-content::chunks.information.types.section-title-text',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::MAIN => 'Основной',
            self::SECTION => 'Заголовок секции',
        };
    }
}
