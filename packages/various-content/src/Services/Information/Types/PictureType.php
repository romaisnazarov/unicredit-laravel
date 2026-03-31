<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Information\Types;

use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Layout;
use Orchid\Support\Color;
use Tech\MainKernel\Enums\BreakpointEnum;
use Tech\MainKernel\Enums\Language;
use Tech\Various\Content\Enums\Information\InformationItemPictureTemplate;
use Tech\Various\Content\Models\Information\InformationItem;
use Tech\Various\Content\Models\Information\InformationItemTranslation;

final class PictureType extends AbstractType
{
    public function getPlatformLayout(): ?Layout
    {
        return \Orchid\Support\Facades\Layout::split(array_map(static fn (Language $lang) => \Orchid\Support\Facades\Layout::rows([
            Upload::make('item.translations_group.'.$lang->value.'.attachments')
                ->groups(InformationItem::pictureGroup(BreakpointEnum::XXL))
                ->title(InformationItemTranslation::picturesTitleByBreakpoint(BreakpointEnum::XXL))
                ->maxFiles(1),

            Upload::make('item.translations_group.'.$lang->value.'.attachments')
                ->groups(InformationItemTranslation::pictureGroup(BreakpointEnum::LG))
                ->title(InformationItemTranslation::picturesTitleByBreakpoint(BreakpointEnum::LG))
                ->maxFiles(2),
            Upload::make('item.translations_group.'.$lang->value.'.attachments')
                ->groups(InformationItemTranslation::pictureGroup(BreakpointEnum::XS))
                ->title(InformationItemTranslation::picturesTitleByBreakpoint(BreakpointEnum::XS))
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

        return isset($tod?->picture()['XS']) ? '<img src="'.$tod->picture()['XS']->url().'" width=40 /> ' : '';
    }

    public function getView(): ViewTypeDto
    {
        $tod = $this->item?->getAttribute('tod');

        $template = isset($this->item->template) ?
            InformationItemPictureTemplate::tryFrom($this->item->template)?->template() :
            InformationItemPictureTemplate::BASE->template();

        return new ViewTypeDto(
            $template,
            [
                'picture' => $tod->picture(),
            ]
        );
    }
}
