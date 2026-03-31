<section @class([
        'image-fullscreen py-40 pt-15@xs pb-25@xs',
        $dto->settings->sectionClasses()
        ]) id="{{ hash('adler32', $dto->banner->id) }}">
    @php
        /**
         * @var \Tech\Various\Content\Views\Dto\BannerDto $dto
         * @var \Tech\Various\Content\Models\Banners\BannerTranslation $bannerTranslation
         */
    $banner = $dto->banner;
    $bannerTranslation = $banner->translation_or_default;
    @endphp
    <x-picture image-class="image-fullscreen__image" :attachments="$bannerTranslation->picture()"/>
    <div class="container">
        <div class="image-fullscreen__wrapper">
            <div class="image-fullscreen__wrapper-main">
                <div class="image-fullscreen__wrapper-text">
                    @if(!empty($bannerTranslation->title))
                        <h1 class="headline white mb-25 mb-15@xs">{!! $bannerTranslation->title !!}</h1>
                    @endif
                    @if(!empty($bannerTranslation->button_link) && !empty($bannerTranslation->button_caption))
                        <a class="button button_white button_text-button" href="{{ $bannerTranslation->button_link }}">
                            {{ $bannerTranslation->button_caption }}
                            <x-svg-use class="button__icon" slug="arrow-right"/>
                        </a>
                    @endif
                </div>
                <div class="image-fullscreen__wrapper-socials">
                    @if($dto->contentSettings['mobile_app_qr_picture'] !== null)
                        <div class="image-fullscreen__wrapper-download">
                                                    <x-image class="image-fullscreen__img-qr" :image="$dto->contentSettings['mobile_app_qr_picture']"/>
                                                    @if(!empty($dto->contentSettings['mobile_app_qr_title']))
                                <p class="text-label white">{!! $dto->contentSettings['mobile_app_qr_title'] !!}</p>
                            @endif
                        </div>
                    @endif
                    <div class="image-fullscreen__wrapper-store">
                        @include('various-content::chunks.apps.base', [
                            'apps' => $dto->contentSettings,
                            'main_class' => 'image-fullscreen__tag',
                        ])
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
