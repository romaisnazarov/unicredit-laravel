<?php

declare(strict_types=1);

namespace Tech\Exchange\Rates\Views;

use Arr;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Rows;
use Orchid\Support\Color;
use Tech\Exchange\Rates\Services\CurrencyRateService;
use Tech\Icons\Services\IconService;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Page\Builder\Services\SiteDictionaryService;
use Tech\Various\Content\Enums\Classes\BreakpointType;
use Tech\Various\Content\Enums\TabsType;

class HistoryRateView extends AbstractView
{
    public function __construct(
        protected CurrencyRateService $currencyRateService,
        protected SiteDictionaryService $dictionaryService,
        private readonly IconService $iconService,
    ) {
    }

    public static function name(): string
    {
        return 'Курсы валют с детальной страницей';
    }

    public static function slug(): string
    {
        return 'history-exchange-rate';
    }

    public function view(Request $request): void
    {
        $tod = $this->pageSectionBuilder->getAttribute('translation_or_default');
        $dataTod = $tod->getAttribute('data');

        $currencyTabs = Arr::pull($dataTod, 'currency_tabs');

        if (empty($currencyTabs)) {
            return;
        }

        $this->iconService->attachUsedIcons(config('exchange-rates.icons'));
        $dictionary = $this->dictionaryService->getMapByCodes(config('exchange-rates.dictionary_keys'));
        $settings = $this->pageSectionBuilder->translation_or_default?->settings;

        $this->data = [
            'currency_tabs' => $currencyTabs,
            'dictionary' => $dictionary,
            'mobileType' => $dataTod['mobile_type'] ?? TabsType::default()->value,
            'dateFrom' => $this->currencyRateService->formattedActualDateTime(),
            'settings' => $settings
        ];

        $this->template = 'exchange-rates::components.history-exchange-rate.base';
    }

    public function tabsPlatform(PageSectionBuilder $sectionBuilder): array
    {
        return [
            'Настройки' => new class ($this->currencyRateService) extends Rows {
                public function __construct(
                    protected CurrencyRateService $currencyRateService,
                ) {
                }

                protected function fields(): iterable
                {
                    $types = $this->currencyRateService->getCurrencyRateTypeGroup()->pluck('rate_type', 'rate_type');

                    return [
                        Group::make([
                            Matrix::make('section.translation.data.currency_tabs')
                                ->title('Табы с курсами валют')
                                ->columns([
                                    'Название' => 'title',
                                    'Группы' => 'types'
                                ])
                                ->fields([
                                    'types' => Select::make()
                                        ->options($types)
                                        ->empty('Не указано'),
                                ])
                                ->maxRows(4)
                        ]),

                        Select::make('section.translation.data.mobile_type')
                            ->title(BreakpointType::XS->optionsTitle('Расположение табов'))
                            ->fromEnum(TabsType::class, 'name'),

                        Button::make(__('Save'))
                            ->type(Color::BASIC)
                            ->icon('bs.check-circle')
                            ->method('save')
                    ];
                }
            }
        ];
    }
}
