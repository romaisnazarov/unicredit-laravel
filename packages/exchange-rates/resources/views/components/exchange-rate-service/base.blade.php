<?php
    use \Tech\Various\Content\Enums\TabsType;
    /**
     * @var array $data
     * @var \Tech\Page\Builder\Model\PageBuilders\SectionSettings $settings
     * */

    $title = $data['title'] ?? '';
    $buttons = $data['buttons'] ?? [];
    $links = $data['links'] ?? [];
    $rates = $data['currency_rates'] ?? [];
    $infoText = $data['info_text'] ?? null;
    $dictionary = $data['dictionary'] ?? [];
    $isTabsVerticalMobile = TabsType::isColumn($data['tab_mobile_type'] ?? null);
    $settings = $data['settings'];
?>
<section @class(["services", $settings->sectionClasses()])>
    <div class="container">
        <h3 class="section-headline mb-40 mb-20@xs">{{ $title }}</h3>
        <div class="row rg-40@sm rg-20@xs">
            <div class="col-6 col-12@sm col-3@xs">
                <div class="services__rates tabs">
                    <div class="services__rates-head mb-25 mb-20@xs">
                        <p class="text-title">{{ $dictionary['exchange_rates'] ?? 'Exchange rates' }}</p>
                        @if($infoText)
                            <span class="info d-inline-block">
                                <i class="info__img"
                                   data-tippy="<p class=&quot;text-body mr-30&quot style=&quot;text-transform:none&quot;>{{ $infoText }}</p>
                                                <button class=&quot;info__button-close&quot;>
                                                    <svg><use href=&quot;#close&quot; x=&quot;0&quot; y=&quot;0&quot;></use></svg>
                                                </button>"
                                   data-tippy-position="top-start"
                                   data-tippy-theme="info-theme"
                                   data-tippy-trigger="click"
                                   data-tippy-max-width="342">
                                </i></span>
                        @endif
                    </div>
                    <div @class([
                            "tabs__buttons tabs__buttons_wrap-mobile mb-40 mb-30@xs",
                            "tabs__buttons_vertical-mobile" => $isTabsVerticalMobile
                         ])>
                        @foreach($rates as $rate)
                            <button @class([
                                        'tabs__button',
                                        'js-tabs-button-active' => $loop->first
                                    ])
                                    type="button"
                                    data-tab="{{ $rate['title'] }}"
                            >
                                <span>{{ $rate['title'] }}</span>
                            </button>
                        @endforeach
                    </div>
                    @if(!empty($rates))
                        @foreach($rates as $rate)
                            <div class="services__tab-content" data-tab-content="{{ $rate['title'] }}">
                                <div class="services__wrapper">
                                    <div class="services__currency-head">
                                        <span class="text-disclaimer services__currency-item-text">{{ $dictionary['exchange_rates'] ?? 'Exchange rates' }}</span>
                                        <span class="text-disclaimer services__currency-item-text">{{ $dictionary['purchase'] ?? 'Purchase' }}</span>
                                        <span class="text-disclaimer services__currency-item-text">{{ $dictionary['sale'] ?? 'Sale' }}</span>
                                    </div>
                                    <div class="services__currency-body">
                                        @foreach($rate['rates'] as $itemRate)
                                            <div class="services__currency-item">
                                                <div class="services__currency-item-wrap">
                                                    <x-svg-use class="services__currency-item-img" slug="flag-{{ $itemRate['currency_debit'] }}"/>
                                                    <span class="text-body">{{ $itemRate['currency_debit'] }}</span>
                                                </div>
                                                <span class="text-subtitle services__currency-item-text">{{ $itemRate['buy_rate'] }}</span>
                                                <span class="text-subtitle services__currency-item-text">{{ $itemRate['sell_rate'] }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                    @if($buttons)
                                        <div class="services__btn-wrapper">
                                            @foreach($buttons as $btn)
                                                <a @class([
                                                    'button w-100@xs',
                                                    'button_white services__btn-white' => !$loop->first
                                                ]) href="{{ $btn['link'] }}">{{ $btn['name'] }}
                                                </a>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="services__currency-body">
                            <p class="text-title mb-10">{{ $dictionary['rates_not_found'] ?? 'Rates not found' }}</p>
                            <p class="text-body">{{ $dictionary['rates_loading_error'] ?? 'Rates loading error' }}</p>
                        </div>
                    @endif
                </div>
            </div>
            <div class="col-6 col-12@sm col-3@xs">
                <div class="services__items">
                    @foreach($links as $link)
                        <a @class([
                            "services__item",
                            "minH-[130px]" => empty($rates)
                        ]) href="{{ $link['link'] }}">
                            <div>
                                <p class="text-hero mb-10">{{ $link['name'] }}</p>
                                <p class="text-body">{{ $link['text'] }}</p>
                            </div>
                            <button class="services__link">
                                <x-svg-use class="services__arrow" slug="arrow-right"/>
                            </button>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
