@php
    /**
     * @var \Tech\Various\Content\Views\Dto\BannerDto $dto
     * @var \Tech\Various\Content\Models\Banners\BannerTranslation $bannerTranslation
     * @var \Tech\Various\Content\Views\Settings\BannerSettings $settings
     */
    $banner = $dto->banner;
    $bannerTranslation = $banner->translation_or_default;
    $withButton = !empty($bannerTranslation->button_link) && !empty($bannerTranslation->button_caption);
@endphp

<section @class([
        'banner-background',
        'banner-background_big' => $dto->settings->bannerSize()->isBig(),
        $dto->settings?->sectionClasses(useDefaultMt: false)]
        ) id="{{ hash('adler32', $banner->id) }}">
    <div class="container banner-background__container-content">
        @include($dto->settings?->heroTypeTemplate())
    </div>
    <div class="banner-background__container-background {{ $dto->gradientClass }}">
        <div class="banner-background__image-wrapper">
            <x-picture :attachments="$bannerTranslation->picture()"/>
        </div>
    </div>
</section>
