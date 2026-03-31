<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Services\Attributes\Types;

use Illuminate\Support\Collection;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Layouts\Modal;
use Orchid\Support\Facades\Layout;
use Tech\Atm\Office\Model\AttributeValue;
use Tech\MainKernel\Enums\Language;

class DefaultType implements AttributeType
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
                    ->type('number')
            ]),
        )
            ->size(Modal::SIZE_XL)
            ->applyButton('Сохранить')
            ->async('asyncGetValueAttribute');
    }

    public function prepareAttributeValue(AttributeValue $attributeValue): ?Collection
    {
        return null;
    }


    public function prepareFilterAttributeValue(AttributeValue $attributeValue): ?Collection
    {
        return null;
    }
}
