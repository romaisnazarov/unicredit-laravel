@php
    if(empty($picture)){
        return;
 }
@endphp
<div class="card-simple card-simple_p-10">
    <x-picture class="card-simple__picture card-simple__picture_h-210"
               image-class="card-simple__image card-simple__image_w-100" :attachments="$picture"/>
    @if(!empty($title))
        <p class="text-subtitle mt-20 mb-10">{!! $title !!}</p>
    @endif
    @if(!empty($description))
        <p class="text-body">{!! $description !!}</p>
    @endif
    @if(!empty($button_caption) && !empty($button_link))
        @php
            $btnTarget = $banner->translation_or_default->button_target_blank === true ? '_blank' : '_self';
        @endphp
        <a class="button button_text-button mt-10" href="{{ $button_link }}" target="{{ $btnTarget }}">
            {{ $button_caption }}
            <x-svg-use class="button__icon" slug="arrow-right"/>
        </a>
    @endif
</div>
