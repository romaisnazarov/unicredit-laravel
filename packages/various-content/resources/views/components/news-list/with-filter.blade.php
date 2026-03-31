@php
    /**
     * @var \Tech\Page\Builder\Model\PageBuilders\SectionSettings $settings
     * @var string $placeholder
     * @var array $dictionary
     * @var $data
     */
    $settings = $data['settings'];
    $dictionary = $data['dictionary'];
    $placeholder = $data['placeholder'] ?? ($dictionary['news_search'] ?? 'News search');

@endphp

<section @class(["news-search", $settings->sectionClasses()]) data-api-url="/api/v1/news" data-api-tags-url="/api/v1/news-tags"  id="{{ hash('adler32', $data['id']) }}">
    <div class="container">
        <div class="row mb-40 mb-20@xs justify-content-between">
            <div class="col-12">
                <div class="news-search__bar">
                    <div class="news-search__bar-content">
                        <div class="news-search__bar-search">
                            <input class="news-search__bar-search-input" type="text" name="title" placeholder="{{ $placeholder }}" />
                            <x-svg-use class="news-search__bar-search-icon" slug="search"/>
                            <x-svg-use class="news-search__bar-search-clear d-none" slug="clear-search"/>
                        </div>
                        <div class="news-search__bar-date js-datepicker-range">
                            <input class="news-search__bar-date-input" type="text" name="date" readonly="readonly" data-all-period="data-all-period" />
                            <x-svg-use class="news-search__bar-date-icon" slug="calendar"/>
                        </div>
                        <button class="button news-search__bar-button" type="button">{{ $dictionary['find'] ?? 'find' }}</button>
                    </div>
                </div>
                <div class="news-search__wrapper-tags" data-filter-name="tags[]"></div>
                <div class="news-search__item-wrapper" data-link-title={{ $dictionary['read'] ?? 'read' }}></div>
                <div class="news-search__pagination"></div>
            </div>
        </div>
    </div>
</section>
