<?php

declare(strict_types=1);

namespace Tech\Various\Content\Traits;

trait SectionTemplateTrait
{
    public static function templateFromContentOrDefault(?string $contentTemplate): string
    {
        if (!empty($contentTemplate)) {
            $templateCase = self::tryFrom($contentTemplate);
        }

        $templateCase ??= self::default();

        return $templateCase->template();
    }

    abstract private static function default();
}
