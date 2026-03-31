<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Enums;

enum PublishScheduleStatus: string
{
    case NOT_PUBLISHED = 'not_published';
    case PUBLISHED = 'published';
    case FORCE_PUBLISHED = 'force_published';

    public function name(): string
    {
        return $this->value;
    }

    public static function getTranslate($value): string
    {
        return match ($value) {
            self::NOT_PUBLISHED->value => 'Не опубликовано',
            self::PUBLISHED->value => 'Опубликовано',
            self::FORCE_PUBLISHED->value => 'Опубликовано вручную',
        };
    }

    public static function getTranslates(): array
    {
        return [
            self::NOT_PUBLISHED->value => 'Не опубликовано',
            self::PUBLISHED->value => 'Опубликовано',
            self::FORCE_PUBLISHED->value => 'Опубликовано вручную',
        ];
    }
}
