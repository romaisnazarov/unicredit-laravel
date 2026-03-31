<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Layouts\ShortCode;

use Orchid\Screen\Fields\Input;
use Orchid\Screen\Layouts\Rows;

final class ShortCodeShortCodeLayout extends Rows
{
    protected function fields(): iterable
    {
        return [
            Input::make('shortCode.short_code')
                ->type('text')
                ->max(255)
                ->required()
                ->title(__('Шорт-код'))
                ->placeholder(__('Шорт-код')),
        ];
    }
}
