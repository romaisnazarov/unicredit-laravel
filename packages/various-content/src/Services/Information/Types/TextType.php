<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Information\Types;

use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Layout;
use Tech\MainKernel\Enums\Language;
use Str;

class TextType extends AbstractType
{
    public function getPlatformLayout(): ?Layout
    {
        return \Orchid\Support\Facades\Layout::split(array_map(static fn (Language $lang) => \Orchid\Support\Facades\Layout::rows([

            TextArea::make('item.translations_group.'.$lang->value.'.data.text')
                ->rows(6)
                ->title(__(sprintf('Текст [%s]', $lang->value))),

        ]), Language::cases()));
    }

    public function previewContentPlatform(): string
    {
        $data = $this->item
            ?->getAttribute('tod')
            ?->getAttribute('data');

        return isset($data['text']) ? Str::limit(strip_tags($data['text']), 50) : '';
    }

    public function getView(): ViewTypeDto
    {
        $data = $this->item?->tod?->data;

        if ($data === null) {
            $this->fail();
        }

        return new ViewTypeDto(
            'various-content::chunks.information.types.text',
            $data
        );
    }
}
