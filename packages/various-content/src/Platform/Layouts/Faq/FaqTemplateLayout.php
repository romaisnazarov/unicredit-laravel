<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Layouts\Faq;

use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Rows;
use Orchid\Support\Color;
use Tech\Various\Content\Enums\FaqGroupTemplate;

final class FaqTemplateLayout extends Rows
{
    public function __construct(
    ) {
    }

    protected function fields(): iterable
    {
        return [
            Group::make([
                Select::make('section.template')
                    ->title('Шаблон вывода')
                    ->fromEnum(FaqGroupTemplate::class, 'name'),
            ])->alignCenter(),

            Button::make(__('Save'))
                ->type(Color::BASIC)
                ->icon('bs.check-circle')
                ->method('save')
        ];
    }
}
