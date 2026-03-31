@php
/** @var \Tech\Various\Content\Views\Dto\BannerListDto $dto */

$isBig = !$dto->settings->getBannerSize() || $dto->settings->bannerSize()->isBig()
@endphp
<section @class([
    "slider-main",
    $dto->settings->sectionClasses(false)
]) id="{{ hash('adler32', $dto->id) }}">
    <div @class([
        "slider",
        "banner-background__image-wrapper" => !$isBig,
        "slider-main__slider" => $isBig
    ]) data-slider-autoplay="{&quot;delay&quot;:3000}">
        <div class="slider__swiper swiper slider-main__slider-wrapper">
            <div class="slider__slides-wrapper swiper-wrapper">
                @php
                    /**
                     * @var \Tech\Various\Content\Views\Dto\BannerListDto $dto
                     */
                @endphp
                @foreach($dto->banners as $banner)
                    @continue($banner->translation_or_default === null)
                    @php
                        /**
                         * @var \Tech\Various\Content\Models\Banners\BannerTranslation $bannerTranslation
                         */
                        $bannerTranslation = $banner->translation_or_default
                    @endphp
                    <div class="slider__slide swiper-slide slider-main__slide">
                        <x-picture image-class="slider-main__bg-image" :attachments="$bannerTranslation->picture()"/>
                        <div class="container slider-main__container">
                            <div class="slider-main__content">
                                <h2 class="h1 white mb-15 slider-main__heading">{!! $bannerTranslation->title !!}</h2>
                                <p class="text-body white mb-40 mb-15@xs slider-main__text">
                                    {!! $bannerTranslation->description !!}
                                </p>
                                @if(!empty($bannerTranslation->button_link) && !empty($bannerTranslation->button_caption))
                                    <a class="button w-100@xs slider-main__button" href="{{ $bannerTranslation->button_link }}">
                                        {{ $bannerTranslation->button_caption }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @if($dto->banners->count() > 1)
            <div class="slider__pagination slider-main__slider-pagination"></div>
            <div class="slider__navigation slider-main__slider-navigation">
                <button class="slider__button slider__button_play">
                    <x-svg-use class="slider__button-icon" slug="pause"/>
                    <x-svg-use class="slider__button-icon" slug="play"/>
                </button>
                <div class="slider__navigation-buttons">
                    <button class="slider__button slider__button_prev">
                        <x-svg-use class="slider__button-icon" slug="arrow-dropdown"/>
                    </button>
                    <div class="slider__counter"></div>
                    <button class="slider__button slider__button_next">
                        <x-svg-use class="slider__button-icon" slug="arrow-dropdown"/>
                    </button>
                </div>
            </div>
        @endif
    </div>
</section>
