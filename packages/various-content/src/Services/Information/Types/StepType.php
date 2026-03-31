<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Information\Types;

use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Layout;
use Orchid\Support\Color;
use Str;
use Tech\MainKernel\Enums\BreakpointEnum;
use Tech\MainKernel\Enums\Language;
use Tech\Various\Content\Enums\Information\InformationItemStepTemplate;
use Tech\Various\Content\Models\Information\InformationItem;

class StepType extends AbstractType
{
    public function __construct()
    {
    }

    public function getPlatformLayout(): ?Layout
    {
        return \Orchid\Support\Facades\Layout::split(array_map(static fn (Language $lang) => \Orchid\Support\Facades\Layout::rows([

            Input::make('item.translations_group.'.$lang->value.'.data.title')
                ->title(__(sprintf('Заголовок [%s]', $lang->value))),

            TextArea::make('item.translations_group.'.$lang->value.'.data.description')
                ->title(__(sprintf('Описание [%s]', $lang->value)))->rows(10)->hr(),

            Group::make([
                Upload::make('item.translations_group.'.$lang->value.'.attachments')
                    ->groups(InformationItem::pictureGroup(BreakpointEnum::XXL))
                    ->title(__(sprintf(InformationItem::picturesTitleByBreakpoint(BreakpointEnum::XXL), $lang->value)))
                    ->maxFiles(2),
                Upload::make('item.translations_group.'.$lang->value.'.attachments')
                    ->groups('steps_logo')
                    ->title('Изображение для лого')
                    ->maxFiles(1)->hr(),
            ]),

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
        return $preview." <b>".(isset($data['title']) ? Str::limit($data['title'], 20) : '')."</b> ".(isset($data['description']) ? Str::limit($data['description'], 100) : '');
    }

    public function getView(): ViewTypeDto
    {
        $tod = $this->item?->getAttribute('tod');
        $data = $tod?->getAttribute('data');

        $template = isset($this->item->template) ?
            InformationItemStepTemplate::tryFrom($this->item->template)?->template() :
            InformationItemStepTemplate::STEP_BASE->template();

        $logo = $tod->attachment?->where("group", "steps_logo")->first();

        return new ViewTypeDto(
            $template,
            [
                'picture' => $tod->picture(),
                'title' => $data['title'],
                'description' => $data['description'],
                'logo' => $logo
            ]
        );
    }
}
