<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Layouts\ShortCode;

use Orchid\Screen\Fields\Input;
use Orchid\Screen\Layouts\Rows;

final class ShortCodeValueLayout extends Rows
{
    protected function fields(): iterable
    {
        return [
            Input::make('shortCode.value')
                ->type('text')
                ->max(255)
                ->required()
                ->title(__('Значение'))
                ->placeholder(__('Значение')),
        ];
    }
}
