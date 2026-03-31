<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Information\Types;

use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Layout;
use Orchid\Support\Color;
use Str;
use Tech\MainKernel\Enums\BreakpointEnum;
use Tech\MainKernel\Enums\Language;
use Tech\Various\Content\Enums\Information\InformationItemPosterTemplate;
use Tech\Various\Content\Models\Information\InformationItem;

class PosterType extends AbstractType
{
    public function __construct()
    {
    }

    public function getPlatformLayout(): ?Layout
    {
        return \Orchid\Support\Facades\Layout::split(array_map(static fn (Language $lang) => \Orchid\Support\Facades\Layout::rows([

            Matrix::make('item.translations_group.'.$lang->value.'.data.items')
                ->columns([
                    'Текст' => 'text',
                    'Формат' => 'format'
                ])
                ->fields([
                    'text' => TextArea::make(),
                    'format' => Select::make()->options([
                        'text' => 'Обычный текст',
                        'title' => 'Заголовок'
                    ])
                ])
                ->title(__(sprintf('Описание [%s]', $lang->value)))
                ->hr(),

            Upload::make('item.translations_group.'.$lang->value.'.attachments')
                ->groups(InformationItem::pictureGroup(BreakpointEnum::XXL))
                ->title(__(sprintf(InformationItem::picturesTitleByBreakpoint(BreakpointEnum::XXL), $lang->value)))
                ->maxFiles(1),

            Upload::make('item.translations_group.'.$lang->value.'.attachments')
                ->groups(InformationItem::pictureGroup(BreakpointEnum::LG))
                ->title(__(sprintf(InformationItem::picturesTitleByBreakpoint(BreakpointEnum::LG), $lang->value)))
                ->maxFiles(2),
            Upload::make('item.translations_group.'.$lang->value.'.attachments')
                ->groups(InformationItem::pictureGroup(BreakpointEnum::XS))
                ->title(__(sprintf(InformationItem::picturesTitleByBreakpoint(BreakpointEnum::XS), $lang->value)))
                ->maxFiles(2),
            Button::make(__('Save'))
                ->type(Color::BASIC)
                ->icon('bs.check-circle')
                ->method('save')
        ]), Language::cases()));
    }

    public function previewContentPlatform(): string
    {
        $tod = $this->item?->getAttribute('tod');
        $data = $tod?->getAttribute('data');
        $preview = isset($tod?->picture()['XS']) ? '<img src="'.$tod->picture()['XS']->url().'" width=40 /> ' : '';

        $text = '';

        if (isset($data['items']) && ($texts = array_column($data['items'], 'text'))) {
            $text = implode("\n", $texts);
        }

        return $preview."</b> ".Str::limit($text);
    }

    public function getView(): ViewTypeDto
    {
        $tod = $this->item?->getAttribute('tod');
        $data = $tod?->getAttribute('data');

        $template = isset($this->item->template) ?
            InformationItemPosterTemplate::tryFrom($this->item->template)?->template() :
            InformationItemPosterTemplate::BASE->template();

        return new ViewTypeDto(
            $template,
            [
                'picture' => $tod->picture(),
                'items' => $data['items'] ?? [],
            ]
        );
    }
}
