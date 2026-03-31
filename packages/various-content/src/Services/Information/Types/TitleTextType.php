<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Information\Types;

use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Layout;
use Tech\MainKernel\Enums\Language;
use Tech\Various\Content\Enums\TitleTextTemplate;

class TitleTextType extends TextType
{
    public function getPlatformLayout(): ?Layout
    {
        return \Orchid\Support\Facades\Layout::split(array_map(static fn (Language $lang) => \Orchid\Support\Facades\Layout::rows([
            Select::make('item.translations_group.'.$lang->value.'.data.template')
                ->title('Шаблон')
                ->fromEnum(TitleTextTemplate::class, 'name'),
            TextArea::make('item.translations_group.'.$lang->value.'.data.text')
                ->rows(6)
                ->title(__(sprintf('Текст [%s]', $lang->value))),
            Input::make('item.translations_group.'.$lang->value.'.data.classes')
                ->title("Дополнительные классы"),

        ]), Language::cases()));
    }
    public function getView(): ViewTypeDto
    {
        $data = $this->item
            ?->getAttribute('tod')
            ?->getAttribute('data');

        $template = TitleTextTemplate::tryFrom($data['template'] ?? '')?->template()
            ?? TitleTextTemplate::default()->template();

        return new ViewTypeDto(
            $template,
            $data
        );
    }
}
