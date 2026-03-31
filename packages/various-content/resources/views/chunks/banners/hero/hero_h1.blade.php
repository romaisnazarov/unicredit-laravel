@php
    /**
     * @var \Tech\Various\Content\Views\Dto\BannerDto $dto
     * @var \Tech\Various\Content\Models\Banners\BannerTranslation $bannerTranslation
     */
@endphp

<div class="col-12 d-flex flex-direction-column h-100">
    <h2 class="headline white">{!! $bannerTranslation->title !!}</h2>
        <div @class(["mt-auto" => $bannerTranslation->description_position_top === false])>
        @if(!empty($bannerTranslation->description))
            <p class="text-body white mt-10 banner-background__text">
                {!! $bannerTranslation->description !!}
            </p>
        @endif
        @if($withButton)
            @php
                $btnTarget = $bannerTranslation->button_target_blank === true ? '_blank' : '_self';
            @endphp
            <a class="button mt-30 w-100@xs" href="{{ $bannerTranslation->button_link }}" target="{{ $btnTarget }}">
                {{ $bannerTranslation->button_caption }}
            </a>
        @endif
    </div>
</div>
