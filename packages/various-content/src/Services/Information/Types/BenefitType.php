<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\Information\Types;

use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Layout;
use Orchid\Support\Facades\Layout as LayoutFacade;
use Tech\Various\Content\Enums\BenefitTemplate;
use Tech\Various\Content\Platform\Layouts\BenefitLayout;
use Tech\Various\Content\Platform\Layouts\SectionStyleLayout;
use Tech\Various\Content\Repositories\Benefits\BenefitRepository;
use Tech\Various\Content\Services\Benefits\BenefitService;
use Tech\Various\Content\Views\Settings\BenefitSettings;

final class BenefitType extends AbstractType
{
    public function __construct(
        private readonly BenefitRepository $benefitRepository,
        private readonly BenefitService $benefitService,
    ) {
    }

    public function getPlatformLayout(): Layout|array|null
    {
        $this->item->loadMissing('benefits');
        $benefitId = $this->item->benefits()->first()?->id;

        return [
            'Бенефит' => new BenefitLayout($this->benefitRepository, $benefitId, itemKey: 'item'),
            'Шаблон' => LayoutFacade::rows([
                Select::make('item.template')
                    ->title('Шаблон вывода')
                    ->empty('По умолчанию')
                    ->fromEnum(BenefitTemplate::class, 'name')
            ]),
            'Общая стилизация секции' => new SectionStyleLayout('item'),
            'Заголовок' => LayoutFacade::rows([
                Switcher::make('item.translation.settings.is_hidden')
                    ->sendTrueOrFalse()
                    ->title(__('Скрыть заголовок?'))
                    ->value(false),
            ])
        ];
    }

    public function previewContentPlatform(): string
    {
        if ($this->item->id) {
            $title = $this->benefitService->getByInformationItemId($this->item->getKey())?->first()?->title;
        }

        return $title ?? '';
    }

    public function getView(): ViewTypeDto
    {
        $section = $this->item;

        if ($section->tod?->settings === null) {
            $this->fail();
        }

        $template = BenefitTemplate::templateFromContentOrDefault($section->template);

        $benefit = $this->benefitService->withCache()->getByInformationItemId($this->item->getKey())?->first();

        if ($benefit === null) {
            $this->fail();
        }

        return new ViewTypeDto(
            $template,
            [
                'data' => [
                    'settings' => new BenefitSettings($section->tod->settings),
                    'benefit' => $benefit,
                    'id' => $benefit->id,
                ],
            ]
        );
    }
}
