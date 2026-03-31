<?php
    use Tech\Various\Content\Enums\TabsType;
    /**
     * @var array $data
     * @var \Tech\Page\Builder\Model\PageBuilders\SectionSettings $settings
     * */
    $mobileType = $data['mobileType'];
    $tabs = $data['currency_tabs'] ?? [];
    $dict = $data['dictionary'] ?? [];
    $settings = $data['settings'];
    $dateFrom = $data['dateFrom'] ?? null;
    $currentDateInfo = $dict['data_is_current'] . ' ' . $dateFrom;
?>

<section @class(["exchange-rates tabs", $settings->sectionClasses()])>
    <div class="container">
        <div @class([
            "tabs__buttons tabs__buttons_vertical-mobile tabs__buttons_half-tab mb-40 mb-20@xs exchange-rates__tabs",
            "tabs__buttons_vertical-mobile" => $mobileType === TabsType::COLUMN->value
        ])>
            @foreach($tabs as $tab)
                <button
                    @class([
                        'tabs__button',
                        'js-tabs-button-active' => $loop->first,
                    ])
                    type="button"
                    data-tab="{{ $tab['types'] }}"
                >
                    <span>{{ $tab['title'] }}</span>
                </button>
            @endforeach
        </div>
        <div class="exchange-rates__bar">
            <div class="exchange-rates__bar-content">
                <div class="exchange-rates__bar-search">
                    <input class="exchange-rates__bar-search-input" type="text" name="currency"
                           placeholder="{{ $dict['search_by_rate'] ?? 'Find by rate' }}"
                           pattern="[A-Za-z]{1,3}"
                           maxlength="3"
                           oninput="this.value = this.value.replace(/[^A-Za-z]/g, '').toUpperCase().substring(0, 3)"
                           title="{{ $dict['currency_validation_message'] ?? 'Введите код валюты (например: USD, RUR, EUR)' }}"/>
                    <x-svg-use class="exchange-rates__bar-search-icon" slug="search"/>
                    <x-svg-use class="exchange-rates__bar-search-clear d-none" slug="clear-search"/>
                </div>
                <div class="exchange-rates__bar-date js-datepicker">
                    <input class="exchange-rates__bar-date-input" type="text" name="date" readonly="readonly"/>
                    <x-svg-use class="exchange-rates__bar-date-icon" slug="calendar"/>
                </div>
                <button class="button exchange-rates__bar-button" type="button">{{ $dict['find'] ?? 'Find' }}</button>
            </div>
        </div>
        @if($dateFrom)
            <p class="text-body mt-40 mt-20@xs exchange-rates__caption"><b>{{ $currentDateInfo }}</b></p>
        @endif
        <div class="exchange-rates__headline">
            <div class="exchange-rates__headline-text">
                @foreach($tabs as $tab)
                    <div data-tab-content="{{ $tab['types'] }}">
                        <p>{{ $tab['title'] }}</p>
                    </div>
                @endforeach
            </div>
            <div class="exchange-rates__buttons">
                <div class="exchange-rates__download">
                    <button class="exchange-rates__button exchange-rates__button-download" type="button">
                        <x-svg-use class="exchange-rates__button-icon" slug="download"/>
                    </button>
                    <div class="exchange-rates__download-menu">
                        <button class="exchange-rates__download-menu-button" type="button" data-type="csv">
                            <x-svg-use slug="file-csv"/>{{ $dict['export_csv'] ?? 'Export CSV' }}
                        </button>
                        <button class="exchange-rates__download-menu-button" type="button" data-type="xlsx">
                            <x-svg-use slug="file-xls"/>{{ $dict['export_xlsx'] ?? 'Export XLSX' }}
                        </button>
                    </div>
                </div>
                <button class="exchange-rates__button exchange-rates__button-print" type="button">
                    <x-svg-use class="exchange-rates__button-icon" slug="print"/>
                </button>
            </div>
        </div>
        <div class="exchange-rates__table">
            <div class="exchange-rates__table-content">
                <div class="exchange-rates__table-head">
                    <div class="exchange-rates__table-cell">{{ $dict['currency'] ?? 'Currency' }}</div>
                    <div class="exchange-rates__table-cell">{{ $dict['currency'] ?? 'Currency' }}</div>
                    <div class="exchange-rates__table-cell">{{ $dict['unit'] ?? 'Unit' }}</div>
                    <div class="exchange-rates__table-cell">{{ $dict['purchase'] ?? 'Purchase' }}</div>
                    <div class="exchange-rates__table-cell">{{ $dict['sale'] ?? 'Sale' }}</div>
                </div>
                <div class="exchange-rates__table-rows"></div>
            </div>
        </div>
        <p class="text-body mt-40 mt-20@xs exchange-rates__caption">{{ $dict['currency_rates_archive_saves_text'] ?? '' }}</p>
    </div>
</section>

<section @class(["exchange-currency tabs d-none", $settings->sectionClasses()]) data-api-url="api/exchange-rates">
    <div class="container">
        <div class="tabs__buttons tabs__buttons_vertical-mobile tabs__buttons_half-tab mb-40 exchange-currency__tabs">
            @foreach($tabs as $tab)
                <button
                    @class([
                        'tabs__button',
                        'js-tabs-button-active' => $loop->first
                    ])
                    type="button"
                    data-tab="{{ $tab['types'] }}"
                >
                    <span>{{ $tab['title'] }}</span>
                </button>
            @endforeach
        </div>
        <div class="exchange-currency__bar">
            <div class="exchange-currency__bar-content">
                <div class="exchange-currency__bar-buttons">
                    <button class="button exchange-currency__bar-button" type="button" data-chart-type="buy_rate">
                        {{ $dict['purchase'] ?? 'Purchase' }}
                    </button>
                    <button class="button button_disabled exchange-currency__bar-button" type="button" data-chart-type="sell_rate">
                        {{ $dict['sale'] ?? 'Sale' }}
                    </button>
                </div>
                <div class="exchange-currency__bar-date js-datepicker-range">
                    <input class="exchange-currency__bar-date-input" type="text" name="date" readonly="readonly"/>
                    <x-svg-use class="exchange-currency__bar-date-icon" slug="calendar"/>
                </div>
            </div>
        </div>
        <div class="exchange-currency__headline">
            <p class="text-body exchange-currency__headline-text"></p>
            <div class="exchange-currency__buttons">
                <button class="button button_text-button exchange-currency__button-back">
                    {{ $dict['back_list_currencies'] ?? 'Back to the list of currencies' }}
                    <x-svg-use class="button__icon" slug="arrow-right"/>
                </button>
                <div class="exchange-currency__download">
                    <button class="exchange-currency__button exchange-currency__button-download" type="button">
                        <x-svg-use class="exchange-currency__button-icon" slug="download"/>
                    </button>
                    <div class="exchange-currency__download-menu">
                        <button class="exchange-currency__download-menu-button" type="button" data-type="csv">
                            <x-svg-use slug="file-csv"/>{{ $dict['export_csv'] ?? 'Export CSV' }}
                        </button>
                        <button class="exchange-currency__download-menu-button" type="button" data-type="xlsx">
                            <x-svg-use slug="file-xls"/>{{ $dict['export_xlsx'] ?? 'Export XLSX' }}
                        </button>
                    </div>
                </div>
                <button class="exchange-currency__button exchange-currency__button-print" type="button">
                    <x-svg-use class="exchange-currency__button-icon" slug="print"/>
                </button>
            </div>
        </div>
        <canvas class="exchange-currency__canvas"></canvas>
    </div>
</section>
