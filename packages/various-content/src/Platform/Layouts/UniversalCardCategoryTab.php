<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Layouts;

use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Layouts\Rows;
use Orchid\Support\Color;
use Tech\Various\Content\Enums\Classes\BreakpointType;
use Tech\Various\Content\Enums\Classes\CardSize;
use Tech\Various\Content\Enums\Universal\UniversalCardsSectionColor;
use Tech\Various\Content\Enums\Universal\UniversalCardItemTemplate;
use Tech\Various\Content\Enums\Universal\UniversalCardTypeTemplate;
use Tech\Various\Content\Repositories\UniversalCards\UniversalCardCategoryRepository;

final class UniversalCardCategoryTab extends Rows
{
    public function __construct(
        private readonly UniversalCardCategoryRepository $cardCategoryRepository,
        private readonly ?string                         $categoryId,
        private readonly string                          $prefix = 'body',
        private readonly array                           $excluded = [],
        private readonly bool                            $editClasses = true,
        private readonly string                          $itemKey = 'section',
    ) {
    }

    protected function fields(): iterable
    {
        $classesSelects = $this->editClasses ? $this->getClassesSelects() : [];

        return array_filter([
            Group::make([
                Select::make('category')
                    ->title('Категория для добавления')
                    ->required()
                    ->empty('Не выбрано')
                    ->options($this->cardCategoryRepository->getAll()->pluck('title', 'id'))
                    ->value($this->categoryId),

                Link::make('Редактировать категорию карточек')
                    ->when($this->categoryId !== null, function (Link $link): void {
                        $link->route('platform.systems.universal.card.edit', $this->categoryId);
                    })
                    ->canSee($this->categoryId !== null)
                    ->target('_blank')
                    ->icon('bs.pencil'),

                Link::make('Создать категорию карточек')
                    ->route('platform.systems.universal.card.create')
                    ->target('_blank')
                    ->canSee($this->categoryId === null)
                    ->icon('bs.pencil'),
            ])->alignCenter(),
            ...$classesSelects,
            Switcher::make()
                ->name("{$this->itemKey}.translation.settings.additional.title_position_bottom")
                ->title('Заголовок карточки прижат вниз')
                ->sendTrueOrFalse(),

            Button::make(__('Save'))
                ->type(Color::BASIC)
                ->icon('bs.check-circle')
                ->method('save')
        ]);
    }

    private function getClassesSelects(): array
    {
        return array_filter([
            $this->createCardTypeSelect(),
            $this->createCardHeightSelect(),
            $this->createSectionColorSelect(),
            $this->createCardTemplateSelect(),
            $this->createColumnCountsGroup(),
            $this->createRowGapsGroup(),
            $this->createCardPaddingsGroup()
        ]);
    }


    private function createCardTypeSelect(): Select
    {
        return Select::make()
            ->name("{$this->itemKey}.translation.settings.additional.card_type")
            ->title('Тип карточек')
            ->empty('По умолчанию')
            ->fromEnum(UniversalCardTypeTemplate::class, 'name');
    }

    private function createSectionColorSelect(): Select
    {
        return Select::make()
            ->name("{$this->itemKey}.translation.settings.additional.section_color")
            ->title('Цвет фона')
            ->fromEnum(UniversalCardsSectionColor::class, 'name');
    }

    private function createCardTemplateSelect(): Select
    {
        return Select::make()
            ->name("{$this->itemKey}.translation.settings.additional.card_template")
            ->title('Подложка карточки')
            ->fromEnum(UniversalCardItemTemplate::class, 'name');
    }

    private function createRowGapsGroup(): ?Group
    {
        if (in_array('body.row.rg', $this->excluded, true)) {
            return null;
        }

        return Group::make([
            Select::make()
                ->name("{$this->itemKey}.translation.settings.classes.{$this->prefix}.row.rg.".BreakpointType::XXL->value)
                ->title(BreakpointType::XXL->optionsTitle('Отступ между рядами карточек в px'))
                ->empty('По умолчанию')
                ->options(config('various-content.card.row_gap.xxl')),
            Select::make()
                ->name("{$this->itemKey}.translation.settings.classes.{$this->prefix}.row.rg.".BreakpointType::SM->value)
                ->title(BreakpointType::SM->optionsTitle('Отступ между рядами карточек в px'))
                ->empty('По умолчанию')
                ->options(config('various-content.card.row_gap.sm')),
            Select::make()
                ->name("{$this->itemKey}.translation.settings.classes.{$this->prefix}.row.rg.".BreakpointType::XS->value)
                ->title(BreakpointType::XS->optionsTitle('Отступ между рядами карточек в px'))
                ->empty('По умолчанию')
                ->options(config('various-content.card.row_gap.xs'))
        ])->widthColumns('repeat(3, 1fr)');
    }

    private function createColumnCountsGroup(): ?Group
    {
        $columnCounts = array_map(
            fn (BreakpointType $breakpoint) => Select::make("{$this->itemKey}.translation.settings.classes.{$this->prefix}.col.{$breakpoint->value}")
                ->title($breakpoint->optionsTitle('Кол-во колонок'))
                ->empty('По умолчанию')
                ->options(CardSize::titleByClass($breakpoint === BreakpointType::XS)),
            BreakpointType::cases()
        );

        $columnTemplate = sprintf("repeat(%d, 1fr)", count($columnCounts));

        return empty($columnCounts) ? null : Group::make($columnCounts)->widthColumns($columnTemplate);
    }

    private function createCardHeightSelect(): Select
    {
        return Select::make()
            ->name("{$this->itemKey}.translation.settings.classes.{$this->prefix}.card.height")
            ->title('Высота карточек')
            ->empty('По умолчанию')
            ->options(config('various-content.card.height'));
    }

    private function createCardPaddingsGroup(): ?Group
    {
        if (in_array('body.row.rg', $this->excluded, true)) {
            return null;
        }

        return Group::make([
            Select::make()
                ->name("{$this->itemKey}.translation.settings.classes.{$this->prefix}.card_padding.p.".BreakpointType::XXL->value)
                ->title(BreakpointType::XXL->optionsTitle('Внутренний отступ карточки в px'))
                ->empty('По умолчанию', 'p-20')
                ->options(config('various-content.card.card_padding.xxl')),
            Select::make()
                ->name("{$this->itemKey}.translation.settings.classes.{$this->prefix}.card_padding.p.".BreakpointType::XS->value)
                ->title(BreakpointType::XS->optionsTitle('Внутренний отступ карточки в px'))
                ->empty('По умолчанию', 'p-15')
                ->options(config('various-content.card.card_padding.xs'))
        ])->widthColumns('repeat(3, 1fr)');
    }
}
