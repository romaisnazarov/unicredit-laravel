<?php

declare(strict_types=1);

namespace Tech\Various\Content\Platform\Layouts\Faq;

use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Rows;
use Orchid\Support\Color;
use Tech\Various\Content\Repositories\Faq\FaqGroupRepository;

final class FaqLayout extends Rows
{
    public function __construct(
        private readonly FaqGroupRepository $repository,
        private readonly ?string $itemId
    ) {
    }

    protected function fields(): iterable
    {
        return [
            Group::make([
                Select::make('faq_group')
                    ->title('Элемент для добавления')
                    ->required()
                    ->empty('Не выбрано')
                    ->options($this->repository->getAll()->pluck('title', 'id'))
                    ->value($this->itemId),

                Link::make('Редактировать')
                    ->canSee($this->itemId !== null)
                    ->when($this->itemId !== null, function (Link $link): void {
                        $link->route('platform.systems.faq.group.edit', ['group' => $this->itemId]);
                    })
                    ->target('_blank')
                    ->icon('bs.pencil'),

                Link::make('Создать')
                    ->route('platform.systems.faq.group.create')
                    ->target('_blank')
                    ->canSee($this->itemId === null)
                    ->icon('bs.pencil'),
            ])->alignCenter(),

            Button::make(__('Save'))
                ->type(Color::BASIC)
                ->icon('bs.check-circle')
                ->method('save')
        ];
    }
}
