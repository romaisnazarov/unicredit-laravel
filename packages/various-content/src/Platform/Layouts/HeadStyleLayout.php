<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Layouts;

use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Rows;
use Orchid\Support\Color;
use Tech\Various\Content\Enums\Classes\BreakpointType;

final class HeadStyleLayout extends Rows
{
    public function __construct(
        private readonly string $itemKey = 'section',
    ) {
    }

    protected function fields(): iterable
    {
        return [
            Group::make([
                Select::make()
                    ->name("{$this->itemKey}.translation.settings.classes.head.row.mb.".BreakpointType::XXL->value)
                    ->title(BreakpointType::XXL->optionsTitle('Отступ от заголовка вниз в px'))
                    ->empty('По умолчанию')
                    ->options([
                        'mb-20' => '20',
                        'mb-30' => '30',
                        'mb-40' => '40',
                    ]),

                Select::make()
                    ->name("{$this->itemKey}.translation.settings.classes.head.row.mb.".BreakpointType::XS->value)
                    ->title(BreakpointType::XS->optionsTitle('Отступ от заголовка вниз в px'))
                    ->empty('По умолчанию')
                    ->options([
                        'mb-15' => '15',
                        'mb-20' => '20',
                        'mb-25' => '25',
                    ]),
            ])->widthColumns('repeat(2, 1fr)'),

            Button::make(__('Save'))
                ->type(Color::BASIC)
                ->icon('bs.check-circle')
                ->method('save')
        ];
    }
}
