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
        @include('various-content::chunks.banners.container.video', [
               'picture' => $bannerTranslation->picture(),
           ])
    </div>
</section>
