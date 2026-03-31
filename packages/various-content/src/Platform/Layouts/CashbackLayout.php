<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Layouts;

use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Relation;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Layouts\Rows;
use Tech\Various\Content\Models\Partner\Partner;

final class CashbackLayout extends Rows
{
    public function __construct(
        private readonly string $itemKey = 'section',
        private readonly string $saveMethod = 'save'
    ) {
    }

    protected function fields(): iterable
    {
        /** @var string $section */
        $section = $this->query[$this->itemKey];

        return [
            Input::make("{$this->itemKey}.translation.data.main.title")
                ->title(__('Информационный блок - Заголовок'))
                ->max(255),

            Input::make("{$this->itemKey}.translation.data.main.accent")
                ->title(__('Информационный блок - Акцентный текст'))
                ->max(255),

            TextArea::make("{$this->itemKey}.translation.data.main.description")
                ->title(__('Информационный блок - Описание')),

            Input::make("{$this->itemKey}.translation.data.partners.title")
                ->title(__('Партнеры - Заголовок'))
                ->max(255),

            TextArea::make("{$this->itemKey}.translation.data.partners.tooltip")
                ->title(__('Партнеры - Подсказка')),

            Group::make([
                Relation::make("{$this->itemKey}.partners")
                    ->fromModel(Partner::class, 'id')
                    ->allowEmpty()
                    ->multiple()
                    ->displayAppend('full_title')
                    ->title('Партнеры'),

                Link::make('Перейти к списку партнеров секции')
                    ->target('_blank')
                    ->route('platform.systems.partners.list', ["{$this->itemKey}_id" => $section]),
            ])->alignCenter(),

            Button::make(__('Save'))
                ->icon('bs.check-circle')
                ->method($this->saveMethod),
        ];
    }
}
