<?php

declare(strict_types=1);

namespace Tech\Exchange\Rates\Views;

use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\Request;
use Log;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Layouts\Rows;
use Orchid\Support\Color;
use Tech\Exchange\Rates\Model\CurrencyRate;
use Tech\Exchange\Rates\Services\CurrencyRateService;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Services\Builder\AbstractView;
use Tech\Page\Builder\Services\SiteDictionaryService;
use Arr;
use Tech\Various\Content\Enums\Classes\BreakpointType;
use Tech\Various\Content\Enums\TabsType;

final class ExchangeRateServiceView extends AbstractView
{
    public function __construct(
        protected CurrencyRateService $currencyRateService,
        protected SiteDictionaryService $dictionaryService,
    ) {
    }

    public static function name(): string
    {
        return 'Курсы валют и полезные сервисы';
    }

    public static function slug(): string
    {
        return 'exchange-rate-service';
    }

    /**
     * @throws BindingResolutionException
     */
    protected function prepareCurrencyRates(array &$currencyRates): void
    {
        $res = $this->currencyRateService->getLastRatesByType();
        $res = $res->map(static function (CurrencyRate $currencyRate) {
            $currencyRate->setAttribute(
                'key',
                implode('/', $currencyRate->only([
                    'currency_debit',
                    'currency_credit',
                    'rate_type',
                ]))
            );
            return $currencyRate;
        });

        $mapCollectionCurrencyGroup = $res->keyBy('key');

        $currencyRates = array_filter($currencyRates, static fn ($rate) => !empty($rate['groups']));
        $currencyRates = array_map(static function ($rate) use ($mapCollectionCurrencyGroup) {
            $rate['rates'] = array_filter(array_map(static fn ($i) => $mapCollectionCurrencyGroup->get($i)?->toArray(), $rate['groups']));
            return $rate;
        }, $currencyRates);
        $currencyRates = array_filter($currencyRates, static fn ($rate) => !empty($rate['rates']));
    }

    /**
     * @throws BindingResolutionException
     */
    public function view(Request $request): void
    {
        $tod = $this->pageSectionBuilder->translation_or_default;
        $dataTod = $tod->data;

        $currencyRates = Arr::pull($dataTod, 'currency_rates');
        if ($currencyRates === null) {
            Log::error('There are no exchange rates data');
            return;
        }

        $this->prepareCurrencyRates($currencyRates);

        $dictionary = $this->dictionaryService->getMapByCodes(config('exchange-rates.dictionary_keys'));
        $settings = $this->pageSectionBuilder->translation_or_default?->settings;

        $this->data = [
            'title' => $tod?->title,
            'currency_rates' => $currencyRates,
            'dictionary' => $dictionary,
            'settings' => $settings,
            ...$dataTod ?? []
        ];

        $this->template = 'exchange-rates::components.exchange-rate-service.base';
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
                    $groups = $this->currencyRateService->getCurrencyGroups()
                        ->map(static fn (CurrencyRate $item) => ['v' => implode('/', $item->toArray())])
                        ->pluck('v', 'v');

                    return [
                        Select::make('section.translation.data.tab_mobile_type')
                            ->title(BreakpointType::XS->optionsTitle('Расположение табов'))
                            ->fromEnum(TabsType::class, 'name')
                            ->hr(),

                        Group::make([
                            Matrix::make('section.translation.data.currency_rates')
                                ->title('Табы с курсами валют')
                                ->columns([
                                    'Название' => 'title',
                                    'Группы' => 'groups'
                                ])
                                ->fields([
                                    'groups' => Select::make()
                                        ->options($groups)
                                        ->empty('Не указано')
                                        ->multiple(),
                                ])
                                ->maxRows(4),

                            TextArea::make('section.translation.data.info_text')
                                ->title('Информация в tooltip')
                                ->rows(5)
                        ]),
                        Group::make([
                            Matrix::make('section.translation.data.buttons')
                                ->title('Кнопки для курсов валют')
                                ->maxRows(2)
                                ->columns([
                                    'Название' => 'name',
                                    'Ссылка' => 'link'
                                ]),
                            Matrix::make('section.translation.data.links')
                                ->title('Ссылки')
                                ->maxRows(3)
                                ->columns([
                                    'Название' => 'name',
                                    'Описание' => 'text',
                                    'Ссылка' => 'link'
                                ])
                        ]),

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
