<?php

declare(strict_types=1);

namespace Tech\Various\Content\Enums\Information;

enum InformationItemStepTemplate: string
{
    case STEP_BASE = 'step_base';
    case STEP_HISTORY = 'step_history';
    case STEP_IMAGE = 'step_image';
    public function template(): string
    {
        return match ($this) {
            self::STEP_BASE => 'various-content::chunks.information.types.step-base',
            self::STEP_HISTORY => 'various-content::chunks.information.types.step-history',
            self::STEP_IMAGE => 'various-content::chunks.information.types.step-image',
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::STEP_BASE => 'Шаг основной',
            self::STEP_HISTORY => 'Шаг истории',
            self::STEP_IMAGE => 'Шаг просто изображение',
        };
    }
}
