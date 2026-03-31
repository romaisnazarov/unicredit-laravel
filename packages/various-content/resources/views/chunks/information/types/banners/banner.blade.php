@php
    /**
     * @var \Tech\Various\Content\Views\Dto\BannerDto $dto
     * @var \Tech\Various\Content\Models\Banners\BannerTranslation $bannerTranslation
     */
$bannerTranslation = $banner->translation_or_default;
//todo: по-идее не используется и нужно удалить
@endphp
<div class="banner mb-50 mt-60@xs">
    <div class="container">
        <div class="card-banner">
            <x-picture image-class="card-banner__image" :attachments="$bannerTranslation->picture()"/>
            <div class="card-banner__wrapper-main">
                <div class="card-banner__wrapper-text">
                    @if(!empty($bannerTranslation->title))
                        <h2 class="white mb-15">{!! $bannerTranslation->title !!}</h2>
                    @endif
                    @if(!empty($bannerTranslation->description))
                        <p class="text-body primary-k3 mb-15">{!! $bannerTranslation->description !!}</p>
                    @endif
                    @if(!empty($bannerTranslation->button_link) && !empty($bannerTranslation->button_caption))
                        <a class="button button_white button_text-button card-banner__button" href="{{ $bannerTranslation->button_link }}">
                            {{ $bannerTranslation->button_caption }}
                            <x-svg-use class="button__icon" slug="arrow-right"/>
                        </a>
                    @endif
                </div>

                @if(!empty($bannerTranslation->with_app) && !empty($bannerTranslation->settings))
                    @if($bannerTranslation->settings['mobile_app_qr_picture'] !== null)
                        <div class="card-banner__wrapper-download">
                            <x-image class="card-banner__image-download" :image="$dto->contentSettings['mobile_app_qr_picture']"/>
                            @if(!empty($bannerTranslation->settings['mobile_app_qr_title']))
                                <p class="text-label white">{!! $bannerTranslation->settings['mobile_app_qr_title'] !!}</p>
                            @endif
                        </div>
                    @endif
                    <div class="card-banner__wrapper-store">
                        @include('various-content::chunks.apps.base', [
                            'apps' => $bannerTranslation->settings,
                        ])
                    </div>
                @elseif(!empty($bannerTranslation->icon_setting))
                    <x-image class="card-banner__image-icon" :image="$bannerTranslation->icon_setting"/>
                @endif
            </div>
        </div>
    </div>
</div>
