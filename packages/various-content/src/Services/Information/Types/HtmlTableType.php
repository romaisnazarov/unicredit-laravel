<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Information\Types;

use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Layout;
use Tech\MainKernel\Enums\Language;
use Str;

class HtmlTableType extends AbstractType
{
    public function getPlatformLayout(): ?Layout
    {
        return \Orchid\Support\Facades\Layout::split(array_map(static fn (Language $lang) => \Orchid\Support\Facades\Layout::rows([

            TextArea::make('item.translations_group.'.$lang->value.'.data.table')
                ->rows(20)
                ->title(__(sprintf('Таблица [%s]', $lang->value))),

            Matrix::make('item.translations_group.'.$lang->value.'.data.disclaimer')
                ->columns([
                    'Номер' => 'num',
                    'Текст' => 'text',
                ])
                ->fields([
                    'text' => TextArea::make()->rows(5)->required()->style('min-height: 100px; min-width: 100%;'),
                ])
                ->title(__(sprintf('Подпись [%s]', $lang->value))),

        ]), Language::cases()));
    }

    public function previewContentPlatform(): string
    {
        $data = $this->item
            ?->getAttribute('tod')
            ?->getAttribute('data');

        return isset($data['table']) ? Str::limit(strip_tags($data['table']), 70) : '';
    }

    public function getView(): ViewTypeDto
    {
        $data = $this->item
            ?->getAttribute('tod')
            ?->getAttribute('data');

        return new ViewTypeDto(
            'various-content::chunks.information.types.html-table',
            $data
        );
    }
}
