<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Information\Types;

use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Layout;
use Orchid\Support\Color;
use Str;
use Tech\MainKernel\Enums\BreakpointEnum;
use Tech\MainKernel\Enums\Language;
use Tech\Various\Content\Enums\Information\InformationItemTwoPictureCardsTemplate;
use Tech\Various\Content\Models\Information\InformationItemTranslation;

final class TwoPictureCardsType extends AbstractType
{
    public function getPlatformLayout(): ?Layout
    {
        return \Orchid\Support\Facades\Layout::split(array_map(static fn (Language $lang) => \Orchid\Support\Facades\Layout::rows([

            Input::make('item.translations_group.'.$lang->value.'.data.left_title')
                ->title(__(sprintf('Заголовок левой карточки [%s]', $lang->value))),

            Group::make([
                Upload::make('item.translations_group.'.$lang->value.'.attachments')
                    ->groups(InformationItemTranslation::pictureGroup(BreakpointEnum::XXL))
                    ->title(InformationItemTranslation::picturesTitleByBreakpoint(BreakpointEnum::XXL).' (Левая)')
                    ->maxFiles(2),
                Upload::make('item.translations_group.'.$lang->value.'.attachments')
                    ->groups('steps_logo')
                    ->title('Изображение для лого')
                    ->maxFiles(1)->hr(),
            ]),

            Upload::make('item.translations_group.'.$lang->value.'.attachments')
                ->groups(InformationItemTranslation::pictureGroup(BreakpointEnum::LG))
                ->title(InformationItemTranslation::picturesTitleByBreakpoint(BreakpointEnum::LG).' (Левая)')
                ->maxFiles(2),
            Upload::make('item.translations_group.'.$lang->value.'.attachments')
                ->groups(InformationItemTranslation::pictureGroup(BreakpointEnum::XS))
                ->title(InformationItemTranslation::picturesTitleByBreakpoint(BreakpointEnum::XS).' (Левая)')
                ->maxFiles(2),

            Input::make('item.translations_group.'.$lang->value.'.data.right_title')
                ->title(__(sprintf('Заголовок правой карточки [%s]', $lang->value))),

            Group::make([
                Upload::make('item.translations_group.'.$lang->value.'.attachments')
                    ->groups(InformationItemTranslation::pictureGroup(BreakpointEnum::XXL, InformationItemTranslation::rightPictureGroupType()))
                    ->title(InformationItemTranslation::picturesTitleByBreakpoint(BreakpointEnum::XXL).' (Правая)')
                    ->maxFiles(2),
                Upload::make('item.translations_group.'.$lang->value.'.attachments')
                    ->groups('right_steps_logo')
                    ->title('Изображение для лого правой карточки')
                    ->maxFiles(1)->hr(),
            ]),

            Upload::make('item.translations_group.'.$lang->value.'.attachments')
                ->groups('right_'.InformationItemTranslation::pictureGroup(BreakpointEnum::LG, InformationItemTranslation::rightPictureGroupType()))
                ->title(InformationItemTranslation::picturesTitleByBreakpoint(BreakpointEnum::LG).' (Правая)')
                ->maxFiles(2),
            Upload::make('item.translations_group.'.$lang->value.'.attachments')
                ->groups('right_'.InformationItemTranslation::pictureGroup(BreakpointEnum::XS, InformationItemTranslation::rightPictureGroupType()))
                ->title(InformationItemTranslation::picturesTitleByBreakpoint(BreakpointEnum::XS).' (Правая)')
                ->maxFiles(2),

            Button::make(__('Save'))
                ->type(Color::BASIC)
                ->icon('bs.check-circle')
                ->method('save')
        ]), Language::cases()));
    }

    public function previewContentPlatform(): string
    {
        $tod = $this->item?->tod;
        $data = $tod?->data;
        $previewLeft = isset($tod?->picture()['XS']) ? '<img src="'.$tod->picture()['XS']->url().'" width=40 /> ' : '';
        $previewRight = isset($tod?->rightPicture()['XS']) ? '<img src="'.$tod->rightPicture()['XS']->url().'" width=40 /> ' : '';
        return $previewLeft.$previewRight." <b>".(isset($data['left_title']) ? Str::limit($data['left_title'], 20) : '')
            ."</b> "." <b>".(isset($data['right_title']) ? Str::limit($data['right_title'], 20) : '')
            ."</b> ";
    }

    public function getView(): ViewTypeDto
    {
        $tod = $this->item?->tod;
        $data = $tod?->data;

        $template = isset($this->item->template) ?
            InformationItemTwoPictureCardsTemplate::tryFrom($this->item->template)?->template() :
            InformationItemTwoPictureCardsTemplate::BASE->template();

        $leftLogo = $tod->attachment?->where("group", "steps_logo")->first();
        $rightLogo = $tod->attachment?->where("group", "right_steps_logo")->first();

        return new ViewTypeDto(
            $template,
            [
                'left' => [
                    'picture' => $tod->picture(),
                    'title' => $data['left_title'],
                    'logo' => $leftLogo
                ],
                'right' => [
                    'picture' => $tod->rightPicture(),
                    'title' => $data['right_title'],
                    'logo' => $rightLogo
                ],
            ]
        );
    }
}
