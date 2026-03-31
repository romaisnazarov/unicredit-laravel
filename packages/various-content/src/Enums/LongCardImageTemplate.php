<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums;

enum LongCardImageTemplate: string
{
    case SIMPLE = 'simple';
    case COMPOSITE = 'composite';

    public function template(): string
    {
        return match ($this) {
            self::SIMPLE => 'various-content::chunks.benefit.simple',
            self::COMPOSITE => 'various-content::chunks.benefit.composite',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::SIMPLE => 'Простое изображение',
            self::COMPOSITE => 'Заголовок сверху, кнопка снизу, красный андерлайн',
        };
    }

    private static function default(): self
    {
        return self::SIMPLE;
    }

    public static function templateFromContentOrDefault(?string $contentTemplate): string
    {
        if (!empty($contentTemplate)) {
            $templateCase = self::tryFrom($contentTemplate);
        }

        $templateCase ??= self::default();

        return $templateCase->template();
    }
}
