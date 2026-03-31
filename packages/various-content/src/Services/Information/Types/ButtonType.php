<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Information\Types;

use Orchid\Screen\Fields\CheckBox;
use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Layout;
use Tech\MainKernel\Enums\Language;

class ButtonType extends AbstractType
{
    public function getPlatformLayout(): ?Layout
    {
        return \Orchid\Support\Facades\Layout::split(array_map(static fn (Language $lang) => \Orchid\Support\Facades\Layout::rows([
            Matrix::make('item.translations_group.'.$lang->value.'.data.buttons')
                ->columns([
                    'Название' => 'name',
                    'Ссылка' => 'link',
                    'Класс' => 'class',
                    'Тип' => 'type',
                    'Открыть в новой вкладке' => 'target_blank'
                ])->fields([
                    'name' => TextArea::make()->style('min-height: 80px'),
                    'type' => Select::make()->options(['button' => '<button>', 'a' => '<a>']),
                    'target_blank' => CheckBox::make()->sendTrueOrFalse()->value(false)
                ])
                ->title(__(sprintf('Кнопки [%s]', $lang->value))),
        ]), Language::cases()));
    }

    public function previewContentPlatform(): string
    {
        $data = $this->item
            ?->getAttribute('tod')
            ?->getAttribute('data');

        return isset($data['buttons']) ? implode('/', array_map(static fn ($b) => $b['name'], $data['buttons'])) : '';
    }

    public function getView(): ViewTypeDto
    {
        $data = $this->item
            ?->getAttribute('tod')
            ?->getAttribute('data');

        return new ViewTypeDto(
            'various-content::chunks.information.types.button',
            $data
        );
    }
}
