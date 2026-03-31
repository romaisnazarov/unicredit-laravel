@php
    /**
     * @var \Tech\Various\Content\Views\Dto\BannerDto $dto
     * @var \Tech\Various\Content\Models\Banners\BannerTranslation $bannerTranslation
     */
$banner = $dto->banner;
$bannerTranslation = $banner->translation_or_default;
@endphp
<section @class(['banner', $dto->settings->sectionClasses()]) id="{{ hash('adler32', $banner->id) }}">
    <div class="container">
        @include('various-content::chunks.banners.container.base_not_line', [
               'picture' => $bannerTranslation->picture(),
               'title' => $bannerTranslation->title,
               'description' => $bannerTranslation->description,
               'button_caption' => $bannerTranslation->button_caption,
               'button_link' => $bannerTranslation->button_link,
               'settings' => $dto->settings,
               'contentSettings' => $dto->contentSettings,
               'icon_setting' => $bannerTranslation->getAttribute('icon_setting'),
               'icon_text' => $bannerTranslation->getAttribute('icon_text'),
               'gradientClass' => $dto->gradientClass,
           ])
    </div>
</section>
