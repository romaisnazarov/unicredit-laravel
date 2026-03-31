@php
    /**
    * @var \Tech\Various\Content\Views\Dto\BannerDto $dto
    * @var \Tech\Various\Content\Models\Banners\BannerTranslation $bannerTranslation
    * @var \Tech\Various\Content\Models\Banners\BannerBullet $bullet
    * @var \Tech\Various\Content\Views\Settings\BannerSettings $settings
    */
    $bannerTranslation = $dto->banner->translation_or_default;
@endphp

<section @class([
        'banner-product',
        'banner-product_long' => $dto->settings->isBannerLongXs(),
        $dto->settings?->sectionClasses()]
        ) id="{{ hash('adler32', $dto->banner->id) }}">
    <div class="container">
        <div class="banner-product__content">
            <x-picture class='banner-product__picture' image-class='banner-product__image'
                       :attachments="$dto->banner->translation_or_default->picture()"/>
            <div class="banner-product__info">
                @if(!empty($bannerTranslation->title))
                    <h2 class="white banner-product__heading">{!! $bannerTranslation->title !!}</h2>
                @endif
                @if(!empty($bannerTranslation->description))
                    <p @class([
                        "text-body primary-k3 banner-product__text",
                        "mb-15" => !empty($dto->descriptionBullets)
                    ])>{!! $bannerTranslation->description !!}</p>
                @endif
                @if(!empty($dto->descriptionBullets))
                    <ul class="list primary-k3 mb-25">
                        @foreach($dto->descriptionBullets as $bullet)
                            <li>{{ $bullet['text'] }}</li>
                        @endforeach
                    </ul>
                @endif
                @if(!empty($bannerTranslation->button_link) && !empty($bannerTranslation->button_caption))
                    <a href="{{ $bannerTranslation->button_link }}"
                       class="button w-100@xs banner-product__button">{{ $bannerTranslation->button_caption }}</a>
                @endif
            </div>
            @if($bannerTranslation->bullets !== null && $bannerTranslation->bullets->isNotEmpty())
                <div class="banner-product__features">
                    @foreach($bannerTranslation->bullets as $bullet)
                        <div class="banner-product__feature">
                            @if(!empty($bullet->title))
                                <p class="text-subtitle white banner-product__features-title">{!! $bullet->title !!}</p>
                            @endif
                            @if(!empty($bullet->description))
                                <p class="text-body primary-k3 banner-product__features-body">{!! $bullet->description !!}</p>
                            @endif
                            @if(!empty($bullet->button_link) && !empty($bullet->button_caption))
                                <a href="{{ $bullet->button_link }}"
                                   class="button button_white button_text-button banner-product__features-button">
                                    {{ $bullet->button_caption }}
                                    <x-svg-use class="button__icon" slug="arrow-right"/>
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
