<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Services\Attributes\Types;

use Arr;
use Illuminate\Support\Collection;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Modal;
use Orchid\Support\Facades\Layout;
use Tech\Atm\Office\Model\AttributeValue;
use Tech\Icons\Models\Icon;
use Tech\Icons\Orchid\Screens\Fields\IconSelect;
use Tech\MainKernel\Enums\Language;

class PartnerType implements AttributeType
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
                Matrix::make('value.options.icons')
                    ->title('Иконки')
                    ->columns([
                        'Иконка' => 'i',
                        'Тип' => 't'
                    ])
                    ->fields([
                        'i' => IconSelect::make()
                            ->fromModel(Icon::class, 'name', 'slug')
                            ->empty('Не выбрана'),
                        't' => Select::make()
                            ->options([
                                'main' => 'Основная',
                                'point' => 'Для точки'
                            ])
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
            'icons' => Collection::make(
                Arr::get(
                    $attributeValue->getAttribute('options'),
                    'icons',
                    []
                )
            )->mapWithKeys(
                static fn ($i) => [$i['t'] => $i['i']]
            ),
            'v' => $val
        ]);
    }

    public function prepareFilterAttributeValue(AttributeValue $attributeValue): ?Collection
    {
        return Collection::make([
            'name' => $attributeValue->getAttribute('tod')->getAttribute('name'),
            'value' => $attributeValue->getKey(),
            'icons' => Collection::make(
                Arr::get(
                    $attributeValue->getAttribute('options'),
                    'icons',
                    []
                )
            )->mapWithKeys(
                static fn ($i) => [$i['t'] => $i['i']]
            )
        ]);
    }
}
