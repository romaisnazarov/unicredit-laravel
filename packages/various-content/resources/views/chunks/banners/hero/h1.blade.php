@php
    /**
     * @var \Tech\Various\Content\Views\Dto\BannerDto $dto
     * @var \Tech\Various\Content\Models\Banners\BannerTranslation $bannerTranslation
     */
@endphp

<div class="col-12">
    <h2 class="headline white">{!! $bannerTranslation->title !!}</h2>
    @if(!empty($bannerTranslation->description))
        <p class="text-body white mt-10 banner-background__text">
            {!! $bannerTranslation->description !!}
        </p>
    @endif
</div>
