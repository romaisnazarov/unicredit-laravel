<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Layouts;

use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Layouts\Rows;
use Orchid\Support\Color;
use Tech\Page\Builder\Repositories\Pages\PageBuilderRepository;
use Tech\Various\Content\Enums\Classes\BreakpointType;

final class SectionStyleLayout extends Rows
{
    public function __construct(
        private readonly string $itemKey = 'section',
    ) {
    }

    protected function fields(): iterable
    {
        return [
            ...$this->createSpacingFields(field: 'mt', title: 'Отступ секции сверху в px', configKey: 'margin_top'),
            ...$this->createSpacingFields(field: 'pt', title: 'Внутренний отступ до заголовка px', configKey: 'padding_top'),
            ...$this->createSpacingFields(field: 'pb', title: 'Внутренний нижний отступ px', configKey: 'padding_bottom'),

            Switcher::make("{$this->itemKey}.translation.settings.additional.bg_primary")
                ->title('Серая подложка для секции')
                ->sendTrueOrFalse()
                ->hr(),

            Select::make()
                ->name("{$this->itemKey}.translation.settings.additional.pages_for_without_mt")
                ->title('Убрать отступ на страницах:')
                ->options(app(PageBuilderRepository::class)->getAll()->pluck('tod.title', 'id'))
                ->canSee($this->query[$this->itemKey]->through === true)
                ->multiple(),

            Button::make(__('Save'))
                ->type(Color::BASIC)
                ->icon('bs.check-circle')
                ->method('save')
        ];
    }

    private function createSpacingFields(string $field, string $title, string $configKey): array
    {
        return [
            Group::make([
                $this->createSelectField($field, BreakpointType::XXL, $title, $configKey),
                $this->createSelectField($field, BreakpointType::XS, $title, $configKey),
            ])->widthColumns('repeat(2, 1fr)')
        ];
    }

    private function createSelectField(
        string         $field,
        BreakpointType $breakpoint,
        string         $title,
        string         $configKey
    ): Select {
        return Select::make()
            ->name("{$this->itemKey}.translation.settings.classes.section.{$field}.{$breakpoint->value}")
            ->title($breakpoint->optionsTitle($title))
            ->empty('По умолчанию')
            ->options(config("various-content.section.{$configKey}.{$breakpoint->value}"))->hr();
    }
}
