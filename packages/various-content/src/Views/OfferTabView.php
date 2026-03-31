<?php

declare(strict_types=1);

namespace Tech\Various\Content\Views;

use Illuminate\Http\Request;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Rows;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Various\Content\Enums\Classes\BreakpointType;
use Tech\Various\Content\Enums\TabsType;
use Tech\Various\Content\Services\Offers\OfferService;
use Tech\Various\Content\Services\ShortCodes\ShortCodeService;

final class OfferTabView extends AbstractView
{
    public function __construct(
        protected OfferService $offerService,
        private readonly ShortCodeService $shortCodeService,
    ) {
    }

    public static function name(): string
    {
        return 'Список предложений с табами';
    }

    public static function slug(): string
    {
        return 'offer-tab';
    }

    public function view(Request $request): void
    {
        $res = $this->offerService->withCache()->getForViewBySectionId($this->pageSectionBuilder->getKey());
        $tod = $this->pageSectionBuilder->getAttribute('translation_or_default');
        $dataTod = $tod->getAttribute('data');

        foreach ($res as $resItem) {
            foreach ($resItem['offers'] as $offer) {
                foreach ($offer as $item) {
                    if ($item['translation_or_default']['description']) {
                        $item['translation_or_default']['description'] = $this->shortCodeService->replaceShortCodes($item['translation_or_default']['description']);
                    }
                }
            }
        }

        if ($res) {
            $this->data = [
                'title' => $tod->title,
                'items' => $res,
                'isVerticalMobile' => TabsType::isColumn($dataTod['mobile_type'] ?? null),
                'settings' => $this->pageSectionBuilder->translation_or_default?->settings,
                'id' => $this->pageSectionBuilder->id
            ];
        }

        $this->template = 'various-content::components.offer-tab.base';
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        return [
            'Список элементов' => new class () extends Rows {
                protected function fields(): iterable
                {
                    /** @var string $section */
                    $section = $this->query['section'];
                    return [
                        Select::make('section.translation.data.mobile_type')
                            ->title(BreakpointType::XS->optionsTitle('Расположение табов'))
                            ->fromEnum(TabsType::class, 'name'),
                        Link::make('Перейти в динамический список')
                            ->target('_blank')
                            ->route('platform.systems.offer.category.list', [
                                'section' => $section
                            ]),
                    ];
                }
            }
        ];
    }
}
