<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Information\Types;

use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Layout;
use Tech\MainKernel\Enums\Language;
use Str;
use Tech\Various\Content\Enums\Information\InformationItemTextListTemplate;

class TextListType extends AbstractType
{
    public function getPlatformLayout(): ?Layout
    {
        return \Orchid\Support\Facades\Layout::split(array_map(static fn (Language $lang) => \Orchid\Support\Facades\Layout::rows([

            Input::make('item.translations_group.'.$lang->value.'.data.title')
                ->title(__(sprintf('Название [%s]', $lang->value))),

            Matrix::make('item.translations_group.'.$lang->value.'.data.text')
                ->columns([
                    'Текст' => 'text',
                    'Доп. классы' => 'classes'
                ])
                ->fields([
                    'text' => TextArea::make()->rows(5)->required()->style('min-height: 100px; min-width: 100%;'),
                    'classes' => Select::make()
                        ->multiple()
                        ->options([
                            'mt-20' => 'Отступ сверху 20px'
                        ])
                ])
                ->title(__(sprintf('Список [%s]', $lang->value))),

            Input::make('item.translations_group.'.$lang->value.'.data.classes')
                ->title("Дополнительные классы"),

            //todo: избавиться при рефакторинге
            Switcher::make('item.translations_group.'.$lang->value.'.data.list')
                ->title("Маркированный или нумерованный список")
                ->help("Если выключена, то каждый пункт будет параграфом")
                ->value(true)
                ->sendTrueOrFalse(),

            Select::make("item.translations_group.{$lang->value}.data.list_tag")
                ->title('Тип списка')
                ->options([
                    'ul' => 'Маркированный',
                    'ol' => 'Нумерованный',
                ]),

            Switcher::make('item.translations_group.'.$lang->value.'.data.line')
                ->title('Добавить линию снизу')
                ->sendTrueOrFalse()

        ]), Language::cases()));
    }

    public function previewContentPlatform(): string
    {
        $data = $this->item
            ?->getAttribute('tod')
            ?->getAttribute('data');

        return isset($data['text']) ? Str::limit(implode(' - ', [$data['title'] ?? null,  implode('/', array_map(static fn ($b) => $b['text'], $data['text']))]), 60) : '';
    }

    public function getView(): ViewTypeDto
    {
        $data = $this->item?->tod?->data;

        if ($data === null) {
            $this->fail();
        }

        $data['list_tag'] ??= 'ul';

        return new ViewTypeDto(
            $this->item->template ? InformationItemTextListTemplate::tryFrom($this->item->template)->template() : InformationItemTextListTemplate::TEXT_LIST_MAIN->template(),
            $data
        );
    }
}
