@php
    /**
    * @var $banner
     */
    $btnTarget = $banner->translation_or_default->button_target_blank === true ? '_blank' : '_self';
@endphp

<div class="card-image card-image_absolute-image p-30 p-15@xs">
    @if(!empty($title))
        <h2 class="section-title white"> {!! $title !!}</h2>
    @endif
    @if(!empty($description))
        <p class="text-body white mt-15">{!! $description !!}</p>
    @endif
    <x-picture image-class="card-image__image" :attachments="$picture"/>
    @if(!empty($button_caption) && !empty($button_link))
        <div class="card-image__wrapper-btn">
            <a class="button button_white w-100@xs mt-auto"
               href="{{ $button_link }}"
               target="{{ $btnTarget }}"
            >
                {{ $button_caption }}
            </a>
        </div>
    @endif
</div>
