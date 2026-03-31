@php
    /**
     * @var \Tech\Various\Content\Views\Dto\BannerDto $dto
     * @var \Tech\Various\Content\Models\Banners\BannerTranslation $bannerTranslation
     */
$banner = $dto->banner;
$bannerTranslation = $banner->translation_or_default;
@endphp

<section @class(['image-figure', $dto->settings->sectionClasses()]) id="{{ hash('adler32', $banner->id) }}">
    <div class="container">
        <h3 @class([
            "section-headline",
            "mb-40 mb-20@xs" => empty($bannerTranslation->description),
            "mb-15" => !empty($bannerTranslation->description)
        ])>{!! $bannerTranslation->title !!}</h3>
        @if(!empty($bannerTranslation->description))
            <p class="text-body mb-40 mb-20@xs">
                {!! $bannerTranslation->description !!}
            </p>
        @endif
        <div class="row">
            <div class="col-12 col-3@xs image-figure__image-wrapper">
                <x-picture image-class="image-figure__image" :attachments="$bannerTranslation->picture()"/>
                <button class="button button_white image-figure__button-resize">
                    <svg class="button__icon" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M13.0249 1.26316H7.8876C7.8876 2.20884 8.65434 2.97558 9.60003 2.97558H11.8139L7.39497 7.39495L2.9756 11.8139V9.6C2.9756 8.65431 2.20929 7.88758 1.26318 7.88758V13.0248V14.7368H2.9756H8.11245C8.11245 13.7912 7.34571 13.0248 6.40045 13.0248H4.18655L9.00339 8.20758L13.0249 4.1861V6.4C13.0249 7.34568 13.7912 8.11242 14.7369 8.11242V2.97558V1.26316H13.0249Z" fill="currentColor"></path>
                    </svg>
                </button>
            </div>
            @if(!empty($bannerTranslation->footnote_description))
                <div class="col-12">
                    <p class="text-disclaimer primary-k7 mt-20">{!! $bannerTranslation->footnote_description !!}</p>
                </div>
            @endif
        </div>
        <dialog class="image-figure__dialog">
            <button class="button button_white image-figure__button-close">
                <x-svg-use class="button__icon" slug="close"/>
            </button>
            <div class="image-figure__dialog-inner">
                <x-picture image-class="image-figure__image" :attachments="$bannerTranslation->picture()"/>
                <div class="image-figure__buttons-scale d-flex flex-direction-column rg-10">
                    <button class="button button_white" data-scale="up">
                        <x-svg-use class="button__icon" slug="plus"/>
                    </button>
                    <button class="button button_white" data-scale="down">
                        <x-svg-use class="button__icon" slug="minus"/>
                    </button>
                </div>
            </div>
        </dialog>
    </div>
</section>
