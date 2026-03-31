@php
    /**
     * @var \Tech\Various\Content\Views\Dto\BannerListDto $dto
     * @var \Tech\Various\Content\Models\Banners\Banner $banner
     */
@endphp

<section @class(["get-card", $dto->settings->sectionClasses()]) id="{{ hash('adler32', $dto->id) }}">
    <div class="container get-card__container">
        <div class="get-card__wrapper">
            @foreach($dto->banners as $banner)
                @php($bannerTranslation = $banner->translation_or_default)

                @include('various-content::chunks.banners.big-cards.' . $banner->getAttribute('template'), [
                   'picture' => $bannerTranslation->picture(),
                   'title' => $bannerTranslation->title,
                   'description' => $bannerTranslation->description,
                   'button_caption' => $bannerTranslation->button_caption,
                   'button_link' => $bannerTranslation->button_link,
                   'contentSettings' => $dto->contentSettings,
                ])
            @endforeach
        </div>
    </div>
</section>
