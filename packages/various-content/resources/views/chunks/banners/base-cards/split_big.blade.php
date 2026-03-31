@php
    if(empty($picture)){
        return;
    }
@endphp
<div class="card-news">
    <x-picture class="card-news__picture" image-class="card-news__image" :attachments="$picture"/>
    @if(!empty($title))
        <p class="text-hero mt-20 mb-15 card-news__title">{!! $title !!}</p>
    @endif
    @if(!empty($description))
        <p class="text-body mb-25 card-news__text">{!! $description !!}</p>
    @endif
    @if(!empty($button_caption) && !empty($button_link))
        @php
            $btnTarget = $banner->translation_or_default->button_target_blank === true ? '_blank' : '_self';
        @endphp
        <a class="button button_text-button card-news__button" href="{{ $button_link }}"
           target="{{ $btnTarget }}">{{ $button_caption }}
            <x-svg-use class="button__icon" slug="arrow-right"/>
        </a>
    @endif
</div>
