<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\Programs;

enum ProgramCardTemplate: string
{
    case IMAGE_LEFT_CONTENT_RIGHT = 'image_left_content_right';
    case IMAGE_RIGHT_CONTENT_LEFT = 'image_right_content_left';
    case WHITE_CONTENT_RIGHT = 'white_content_right';
    //transparent отличаются только классами карточки. Можно подумать об объединении
    case TRANSPARENT_IMAGE_LEFT_CONTENT_RIGHT = 'transparent_image_left_content_right';
    case TRANSPARENT_IMAGE_RIGHT_CONTENT_LEFT = 'transparent_image_right_content_left';

    public function template(): string
    {
        return match ($this) {
            self::IMAGE_LEFT_CONTENT_RIGHT => 'various-content::chunks.programs.image_left_content_right',
            self::IMAGE_RIGHT_CONTENT_LEFT => 'various-content::chunks.programs.image_right_content_left',
            self::WHITE_CONTENT_RIGHT => 'various-content::chunks.programs.white_content_right',
            self::TRANSPARENT_IMAGE_LEFT_CONTENT_RIGHT => 'various-content::chunks.programs.transparent_image_left_content_right',
            self::TRANSPARENT_IMAGE_RIGHT_CONTENT_LEFT => 'various-content::chunks.programs.transparent_image_right_content_left',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::IMAGE_LEFT_CONTENT_RIGHT => 'Серый фон. Изображение слева, текстовый контент справа',
            self::IMAGE_RIGHT_CONTENT_LEFT => 'Серый фон. Изображение справа, текстовый контент слева',
            self::TRANSPARENT_IMAGE_LEFT_CONTENT_RIGHT => 'Изображение слева, текстовый контент справа',
            self::TRANSPARENT_IMAGE_RIGHT_CONTENT_LEFT => 'Изображение справа, текстовый контент слева',
            self::WHITE_CONTENT_RIGHT => 'Белый фон. Изображение слева 1/3, текстовый контент слева 2/3' ,
        };
    }

    /**
     * При изменении - скорректируй миграциями все null шаблоны в бд
     */
    public static function getDefault(): self
    {
        return self::IMAGE_LEFT_CONTENT_RIGHT;
    }
}
