<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Platform\Layouts\Page\PageScripts;

use Orchid\Screen\Fields\Input;
use Orchid\Screen\Layouts\Rows;

class PageBuilderScriptTitleLayout extends Rows
{
    protected function fields(): iterable
    {
        return [
            Input::make('script.title')
                ->type('text')
                ->max(255)
                ->required()
                ->title(__('Название'))
                ->placeholder(__('Название')),
        ];
    }
}
