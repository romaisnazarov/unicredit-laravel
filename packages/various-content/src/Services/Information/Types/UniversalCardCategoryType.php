<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Information\Types;

use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Layout;
use Orchid\Screen\Layouts\Rows;
use Orchid\Support\Color;
use Tech\Various\Content\Enums\Universal\UniversalCardTemplate;
use Tech\Various\Content\Platform\Layouts\SectionStyleLayout;
use Tech\Various\Content\Platform\Layouts\UniversalCardCategoryTab;
use Tech\Various\Content\Repositories\Information\InformationItemUniversalCardCategoryRepository;
use Tech\Various\Content\Repositories\UniversalCards\UniversalCardCategoryRepository;
use Tech\Various\Content\Services\UniversalCards\UniversalCardService;
use Tech\Various\Content\Views\Settings\UniversalListSettings;

class UniversalCardCategoryType extends AbstractType
{
    public function __construct(
        protected UniversalCardCategoryRepository                $universalCardCategoryRepository,
        protected InformationItemUniversalCardCategoryRepository $informationItemUniversalCardRepository,
        protected UniversalCardService                           $universalCardCategoryService,
    ) {
    }

    public function getPlatformLayout(): Layout|array|null
    {
        $this->item->loadMissing('universalCardCategory');
        $categoryId = $this->item->universalCardCategory->first()?->id;
        return [
            'Категория карточек' => new UniversalCardCategoryTab($this->universalCardCategoryRepository, $categoryId, itemKey: 'item'),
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
                            ->title(__('Заголовок')),

                        Switcher::make('item.translation.settings.is_hidden')
                            ->sendTrueOrFalse()
                            ->title(__('Скрыть заголовок?'))
                            ->value(false),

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
            'Общая стилизация секции' => new SectionStyleLayout('item')
        ];
    }

    public function previewContentPlatform(): string
    {
        if ($this->item->id) {
            $title = $this->universalCardCategoryService->getByInformationItemId($this->item->getKey())?->first()?->title;
        }
        return $title ?? '';
    }

    public function getView(): ViewTypeDto
    {
        if ($this->item->tod?->settings === null) {
            $this->fail();
        }

        $cards = $this->universalCardCategoryService->getByInformationItemId($this->item->getKey())?->first()->cards;

        if ($cards === null || $cards->isEmpty()) {
            $this->fail();
        }

        $template = isset($this->item->template) ?
            UniversalCardTemplate::tryFrom($this->item->template)?->template() :
            'various-content::chunks.information.types.universal_card';

        return new ViewTypeDto(
            $template,
            [
                'data' => [
                    'title' => $this->item->tod['data']['title'] ?? '',
                    'description' => $this->item->tod['data']['description'] ?? '',
                    'settings' => new UniversalListSettings($this->item->tod->settings),
                    'cards' => $cards,
                    'id' => $this->item->id,
                ],
            ]
        );
    }
}
