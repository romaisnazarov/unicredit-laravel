<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Layouts;

use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Rows;
use Orchid\Support\Color;
use Tech\Various\Content\Enums\LongCardImagePosition\LongCardImagePositionTemplate;
use Tech\Various\Content\Repositories\Benefits\BenefitRepository;

final class BenefitLayout extends Rows
{
    public function __construct(
        private readonly BenefitRepository $benefitRepository,
        private readonly ?string $itemId,
        private readonly string $itemKey = 'section',
    ) {
    }

    protected function fields(): iterable
    {
        return [
            Group::make([
                Select::make('benefit')
                    ->title('Элемент для добавления')
                    ->required()
                    ->empty('Не выбрано')
                    ->options($this->benefitRepository->getAll()->pluck('tod.admin_title_or_default', 'id'))
                    ->value($this->itemId),

                Link::make('Редактировать бенефит')
                    ->canSee($this->itemId !== null)
                    ->when($this->itemId !== null, function (Link $link): void {
                        $link->route('platform.systems.benefit.edit', ['benefit' => $this->itemId]);
                    })
                    ->target('_blank')
                    ->icon('bs.pencil'),

                Link::make('Создать бенефит')
                    ->route('platform.systems.benefit.create')
                    ->target('_blank')
                    ->canSee($this->itemId === null)
                    ->icon('bs.pencil'),
            ])->alignCenter(),

            Select::make("{$this->itemKey}.translation.settings.additional.long_card.image_position")
                ->title('Позиция изображения')
                ->fromEnum(LongCardImagePositionTemplate::class, 'name'),

            Button::make(__('Save'))
                ->type(Color::BASIC)
                ->icon('bs.check-circle')
                ->method('save')
        ];
    }
}
