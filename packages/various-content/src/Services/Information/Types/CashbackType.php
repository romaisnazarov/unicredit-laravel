<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Information\Types;

use Illuminate\Support\Str;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Layout;
use Orchid\Screen\Layouts\Rows;
use Orchid\Support\Color;
use Tech\Various\Content\Platform\Layouts\CashbackLayout;
use Tech\Various\Content\Repositories\PartnerRepository;
use Tech\Various\Content\Views\Dto\CashbackDto;

final class CashbackType extends AbstractType
{
    private int $limit = 8;

    public function __construct(
        private readonly PartnerRepository $partnerRepository,
    ) {
    }

    public function getPlatformLayout(): Layout|array|null
    {
        return [
            'Общие данные' => new class () extends Rows {
                protected function fields(): iterable
                {
                    return [
                        Input::make('item.translation.locale')
                            ->title(__('Locale'))
                            ->value(app()->getLocale())
                            ->readonly(),

                        Input::make('item.translation.data.title')
                            ->type('text')
                            ->max(255)
                            ->title(__('Заголовок'))
                            ->required(),

                        TextArea::make('item.translation.data.description')
                            ->rows(8)
                            ->title(__('Описание')),

                        Button::make(__('Save'))
                            ->type(Color::BASIC)
                            ->icon('bs.check-circle')
                            ->method('save')
                    ];
                }
            },
            'Кэшбек' => new CashbackLayout('item', 'saveCashback'),
        ];
    }

    public function previewContentPlatform(): string
    {
        $data = $this->item
            ?->getAttribute('tod')
            ?->getAttribute('data');

        return isset($data['title']) ? Str::limit($data['title'], 50) : '';
    }

    public function getView(): ViewTypeDto
    {
        $item = $this->item;

        if ($item->tod === null) {
            $this->fail();
        }

        if ($item->partners()->exists()) {
            $partners = $this->partnerRepository->getActual($this->limit, $item->id, 'informationItems');
        } else {
            $partners = $this->partnerRepository->getActual($this->limit);
        }

        if ($partners->isEmpty()) {
            $this->fail();
        }
        return new ViewTypeDto('various-content::components.cashback.base', [
            'dto' => new CashbackDto(
                title: $item->tod->data['title'],
                partners: $partners,
                description: $item->tod->data['description'],
                mainTitle: $item->tod->data['main']['title'] ?? '',
                mainAccent: $item->tod->data['main']['accent'] ?? '',
                mainDescription: $item->tod->data['main']['description'] ?? '',
                partnersTitle: $item->tod->data['partners']['title'] ?? '',
                partnersTooltip: $item->tod->data['partners']['tooltip'] ?? '',
                settings: $item->tod?->settings,
                id: $item->id
            )
        ]);
    }
}
