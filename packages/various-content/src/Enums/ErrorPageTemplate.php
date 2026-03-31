<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums;

enum ErrorPageTemplate: string
{
    case NOT_FOUND = 'not_found';
    case HTTP_INTERNAL_SERVER_ERROR = 'http_internal_server_error';

    public function template(): string
    {
        return match ($this) {
            self::NOT_FOUND => 'various-content::components.error-page-content.404',
            self::HTTP_INTERNAL_SERVER_ERROR => 'various-content::components.error-page-content.500',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::NOT_FOUND => '404. Страница не найдена',
            self::HTTP_INTERNAL_SERVER_ERROR => '500. Внутренняя ошибка сервера',
        };
    }

    private static function default(): self
    {
        return self::NOT_FOUND;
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
