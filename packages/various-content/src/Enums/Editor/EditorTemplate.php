<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\Editor;

enum EditorTemplate: string
{
    case MAIN = 'base';
    case GRAY_BG = 'gray-bg';
    case IMG_RIGHT = 'img-right';
    case MAIN_FULL = 'base-full';
    case IFRAME = 'iframe';

    public function name(): string
    {
        return match ($this) {
            self::MAIN => 'Основной',
            self::GRAY_BG => 'Серая подложка',
            self::IMG_RIGHT => 'Текст слева, изображение справа',
            self::MAIN_FULL => 'Основной, на всю ширину страницы',
            self::IFRAME => 'Для компонента Iframe',
        };
    }

    public function template(): string
    {
        return match ($this) {
            self::MAIN => 'various-content::components.editor.base',
            self::GRAY_BG => 'various-content::components.editor.gray-bg',
            self::IMG_RIGHT => 'various-content::components.editor.img-right',
            self::MAIN_FULL => 'various-content::components.editor.base-full',
            self::IFRAME => 'various-content::components.editor.iframe',
        };
    }
}
