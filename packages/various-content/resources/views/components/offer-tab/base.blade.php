@php
    use Tech\Various\Content\Enums\OfferType;
    /**
     * @var array $data
     * @var \Tech\Page\Builder\Model\PageBuilders\SectionSettings $settings
     * */
    $isVerticalMobile = $data['isVerticalMobile'] ?? false;
    $title = $data['title'] ?? '';
    $categories = $data['items'] ?? [];
    $settings = $data['settings'];
@endphp

<section @class(["offers tabs", $settings->sectionClasses()]) id="{{ hash('adler32', $data['id']) }}">
    <div class="container">
        <h3 class="mb-40 mb-20@xs">{{$title}}</h3>
        <div @class([
            "tabs__buttons tabs__buttons_fix-width mb-40 mb-20@xs",
            "tabs__buttons_vertical-mobile" => $isVerticalMobile
        ])>
            @foreach($categories as $key => $category)
                <button @class([
                            "tabs__button",
                            "js-tabs-button-active" => !$key
                        ])
                        type="button"
                        data-tab="{{ hash('adler32', $category['id']) }}"
                >
                    <span>{{$category['translation_or_default']['title']}}</span>
                </button>
            @endforeach

        </div>
        @foreach($categories as $key => $category)
            <div data-tab-content="{{ hash('adler32', $category['id']) }}">
                <div class="row rg-20@xs">
                    @foreach($category['offers'] as $group => $groupedOffers)
                        @php
                            if (count($groupedOffers) === 1  && isset($groupedOffers->first()['translation_or_default']['description'])) {
                                if (count($category['offers']) === 1) {
                                    $template = 'various-content::chunks.offers.wrapped_img_description';
                                } else {
                                    $template = 'various-content::chunks.offers.wrapped_img';
                                }
                            } else {
                                $template = 'various-content::chunks.offers.wrapped_img';
                            }
                        @endphp
                        @includeWhen((int)$group === OfferType::IMAGE->value, $template, [
                            'items' => $groupedOffers
                        ])
                        @includeWhen((int)$group === OfferType::WITHOUT_IMAGE->value, 'various-content::chunks.offers.wrapped', [
                            'items' => $groupedOffers
                        ])
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</section>
