@php
    /**
    * @var array $data
    */
@endphp

<section class="offices">
    <div class="offices__map" data-padding="0.01"></div>
    <div class="offices__list d-none"></div>
    <aside class="offices__aside"
           data-i18n-clock="{{ $data['dictionary']['working_hours'] }}"
           data-i18n-road="{{ $data['dictionary']['get_direction'] }}"
           data-i18n-phone="{{ $data['dictionary']['phone'] }}"
           data-i18n-additional="{{ $data['dictionary']['additional_information'] }}">
        <div class="offices__aside-bg"></div>
        <div class="offices__aside-content">
            <button class="offices__swipe-close-button" type="button"></button>
            <div class="offices__filter">
                <div class="offices__filter-top">
                    <div class="offices__search">
                        <div class="offices__search-field">
                            <x-svg-use class="offices__search-field-icon" slug="search"/>
                            <input class="offices__search-field-input"
                                   type="text"
                                   name="address"
                                   placeholder="{{ $data['dictionary']['city_address'] }}"
                                   autocomplete="off"
                                   data-key="{{ $data['yandex_geocoder_api_key'] }}"/>
                            <button class="offices__search-field-reset d-none" type="button">
                                <x-svg-use class="button__icon" slug="close"/>
                            </button>
                        </div>
                    </div>
                    <div class="offices__filter-buttons">
                        <button class="chip chip_active offices__filter-button" type="button" data-type="offices">
                            <span>{{ $data['dictionary']['branches'] }}</span>
                        </button>
                        <button class="chip offices__filter-button" type="button" data-type="atms">
                            <span>{{ $data['dictionary']['atms'] }}</span>
                        </button>
                        <button class="chip offices__filter-button" type="button" data-type="available">
                            <span>{{ $data['dictionary']['available_now'] }}</span>
                        </button>
                    </div>
                </div>
                <div class="offices__filter-bottom">
                    <div class="offices__filter-bottom-content">
                        <div class="offices__filter-offices"></div>
                    </div>
                </div>
            </div>
            <div class="offices__office d-none">
                <button class="button button_icon-only offices__office-close" type="button">
                    <x-svg-use class="button__icon" slug="close"/>
                </button>
                <div class="offices__office-content"></div>
            </div>
        </div>
    </aside>
    <div class="offices__buttons">
        <button class="button button_white button_light offices__button">
            <x-svg-use class="button__icon" slug="list"/>{{ $data['dictionary']['by_list'] }}
        </button>
        <button class="button button_white button_light d-none offices__button">
            <x-svg-use class="button__icon" slug="location"/>{{ $data['dictionary']['on_map'] }}
        </button>
    </div>
</section>

@push('scripts')
    <script
        src="https://api-maps.yandex.ru/v3/?apikey={{ $data['yandex_map_api_key'] }}&amp;lang={{ $data['yandex_locale'] }}"
        defer
    ></script>
@endpush
