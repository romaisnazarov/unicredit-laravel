<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Information\Types;

use App\Orchid\Fields\ColorPicker;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Layout;
use Orchid\Support\Color;
use Str;
use Tech\MainKernel\Enums\BreakpointEnum;
use Tech\MainKernel\Enums\Language;
use Tech\Various\Content\Models\Information\InformationItem;

class CharAndLegendType extends AbstractType
{
    public function __construct()
    {
    }

    public function getPlatformLayout(): ?Layout
    {
        return \Orchid\Support\Facades\Layout::split(array_map(static fn (Language $lang) => \Orchid\Support\Facades\Layout::rows([
            Matrix::make('item.translations_group.'.$lang->value.'.data.legend')
                ->title(__(sprintf('Легенда [%s]', $lang->value)))
                ->columns([
                    'Цвет' => 'color',
                    'Название' => 'name',
                    'Процент' => 'percent'
                ])->fields([
                    'color' => ColorPicker::make()
                        ->title('')
                        ->value('#ff0000'),
                    'percent' => Input::make()
                        ->type('number')

                ]),
            Upload::make('item.translations_group.'.$lang->value.'.attachments')
                ->groups(InformationItem::pictureGroup(BreakpointEnum::XXL))
                ->title(__(sprintf(InformationItem::picturesTitleByBreakpoint(BreakpointEnum::XXL), $lang->value)))
                ->maxFiles(1),
            Upload::make('item.translations_group.'.$lang->value.'.attachments')
                ->groups(InformationItem::pictureGroup(BreakpointEnum::LG))
                ->title(__(sprintf(InformationItem::picturesTitleByBreakpoint(BreakpointEnum::LG), $lang->value)))
                ->maxFiles(1),
            Upload::make('item.translations_group.'.$lang->value.'.attachments')
                ->groups(InformationItem::pictureGroup(BreakpointEnum::XS))
                ->title(__(sprintf(InformationItem::picturesTitleByBreakpoint(BreakpointEnum::XS), $lang->value)))
                ->maxFiles(1),
            Input::make('item.translations_group.'.$lang->value.'.data.classes')
                ->title("Дополнительные классы"),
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
        $preview = isset($tod?->picture()['XS']) && $tod->picture()['XS']->url() ? '<img src="'.$tod->picture()['XS']->url().'" width=40 /> ' : '';
        return isset($data['title']) && isset($data['description']) ? $preview." <b>".Str::limit($data['title'], 20)."</b> ".Str::limit($data['description'], 100) : '';
    }

    public function getView(): ViewTypeDto
    {
        $tod = $this->item?->getAttribute('tod');
        $data = $tod?->getAttribute('data');
        return new ViewTypeDto(
            'various-content::chunks.information.types.char_and_legend',
            [
                'picture' => $tod->picture(),
                'legend' => $data['legend'] ?? [],
                'classes' => $data['classes'] ?? ''
            ]
        );
    }
}
