<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums;

enum BenefitTemplate: string
{
    case MAIN = 'benefits_base';
    case RED_UNDER = 'img-red-underline';
    case BENEFITS_TILES = 'benefits_tiles';
    case BENEFITS_TITLE_LEFT = 'benefits_title_left';
    case TITLE_LEFT_TEXT_AND_BENEFITS_IN = 'title_left_text_and_benefits_in';

    public function template(): string
    {
        return match ($this) {
            self::MAIN => 'various-content::components.benefit.base',
            self::RED_UNDER => 'various-content::components.benefit.img-red-underline',
            self::BENEFITS_TILES => 'various-content::components.benefit.benefits-tiles',
            self::BENEFITS_TITLE_LEFT => 'various-content::components.benefit.title-left-text-and-image',
            self::TITLE_LEFT_TEXT_AND_BENEFITS_IN => 'various-content::components.benefit.title-left-text-and-benefit-in',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::MAIN => 'Основной',
            self::RED_UNDER => 'Основной, изображение с красной линией',
            self::BENEFITS_TILES => 'Плитками',
            self::BENEFITS_TITLE_LEFT => 'Заголовок и картинка в тексте',
            self::TITLE_LEFT_TEXT_AND_BENEFITS_IN => 'Заголовок и бенефиты в тексте',
        };
    }

    private static function default(): self
    {
        return self::MAIN;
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
