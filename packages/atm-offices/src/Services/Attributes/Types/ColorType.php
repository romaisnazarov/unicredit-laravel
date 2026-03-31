<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Services\Attributes\Types;

use Illuminate\Support\Collection;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Layouts\Modal;
use Orchid\Support\Facades\Layout;
use Tech\Atm\Office\Model\AttributeValue;
use Tech\MainKernel\Enums\Language;
use Arr;

class ColorType implements AttributeType
{
    public function platformModalEditValue(): Modal
    {
        return Layout::modal(
            'valueAttribute',
            Layout::rows([
                Group::make(
                    array_map(static fn (Language $lang) => Input::make('value.translations_group.'.$lang->value.'.name')
                        ->title(__($lang->name()))
                        ->required(), Language::cases())
                ),
                Input::make('value.sort')
                    ->title('Сортировка')
                    ->type('number'),
                Matrix::make('value.options.colors')
                    ->title('Цвета')
                    ->columns([
                        'Цвет' => 'c'
                    ])
                    ->fields([
                        'c' => Input::make()
                            ->type('color')
                            ->title('')
                    ])
            ]),
        )
            ->size(Modal::SIZE_XL)
            ->applyButton('Сохранить')
            ->async('asyncGetValueAttribute');
    }

    public function prepareAttributeValue(AttributeValue $attributeValue): ?Collection
    {
        $val = $attributeValue?->getAttribute('tod')?->getAttribute('name');

        return Collection::make([
            'colors' => array_column(
                Arr::get($attributeValue->getAttribute('options'), 'colors', []),
                'c'
            ),
            'v' => $val
        ]);
    }

    public function prepareFilterAttributeValue(AttributeValue $attributeValue): ?Collection
    {
        return null;
    }
}
