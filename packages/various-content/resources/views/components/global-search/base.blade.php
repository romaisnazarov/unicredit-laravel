@php
    /**
     * @var \Tech\Page\Builder\Model\PageBuilders\SectionSettings $settings
     * @var string $placeholder
     * @var array $dictionary
     * @var $data
     */
    $settings = $data['settings'];
    $dictionary = $data['dictionary'];
    $placeholder = $data['placeholder'] ?? ($dictionary['site_search'] ?? 'Site search');

@endphp

<section @class(["global-search tabs", $settings->sectionClasses()]) data-api-url="/api/v1/search">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-12">
                <div class="global-search__bar">
                    <div class="global-search__bar-content">
                        <div class="global-search__bar-search">
                            <input class="global-search__bar-search-input" type="text" name="title"
                                   placeholder="{{ $placeholder }}"/>
                            <x-svg-use class="global-search__bar-search-icon" slug="search"/>
                            <x-svg-use class="global-search__bar-search-clear d-none" slug="clear-search"/>
                            <div class="global-search__hints"></div>
                        </div>
                        <div class="global-search__bar-date js-datepicker-range">
                            <input class="global-search__bar-date-input" type="text" name="date" readonly="readonly"
                                   data-all-period="data-all-period"/>
                            <x-svg-use class="global-search__bar-date-icon" slug="calendar"/>
                        </div>
                        <button class="button global-search__bar-button"
                                type="button">{{ $dictionary['find'] ?? 'find' }}
                        </button>
                    </div>
                </div>
                <div class="tabs__buttons tabs__buttons_vertical-mobile tabs__buttons_fix-width mb-40 mb-20@xs"
                     data-button-more="{{ $dictionary['more'] ?? 'more' }}">
                    <button class="tabs__button js-tabs-button-active" type="button" data-tab="tab-1">
                        <span>{{ $dictionary['tab_pages'] ?? 'Pages' }}</span>
                    </button>
                    <button class="tabs__button" type="button" data-tab="tab-2">
                        <span>{{ $dictionary['tab_documents'] ?? 'Documents' }}</span>
                    </button>
                </div>
                <div data-tab-content="tab-1">
                    <div></div>
                </div>
                <div data-tab-content="tab-2">
                    <div></div>
                </div>
            </div>
        </div>
    </div>
</section>
