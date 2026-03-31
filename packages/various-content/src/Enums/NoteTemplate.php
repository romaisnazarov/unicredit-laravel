<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums;

enum NoteTemplate: string
{
    case MAIN = 'main';
    case WIDE = 'wide';

    case ICON = 'icon';
    case ICON_LEFT = 'icon_left';
    case TITLE_LEFT_CONTENT_RIGHT = 'title_left_content_right';

    public function template(): string
    {
        return match ($this) {
            self::MAIN => 'various-content::components.note.base',
            self::WIDE => 'various-content::components.note.wide',
            self::ICON => 'various-content::components.note.icon',
            self::ICON_LEFT => 'various-content::components.note.icon-left',
            self::TITLE_LEFT_CONTENT_RIGHT => 'various-content::components.note.title-left-content-right',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::MAIN => 'Основной',
            self::WIDE => 'Широкий залитый',
            self::ICON => 'С иконкой',
            self::ICON_LEFT => 'С иконкой слева',
            self::TITLE_LEFT_CONTENT_RIGHT => 'Заголовок слева, контент справа',
        };
    }
}
