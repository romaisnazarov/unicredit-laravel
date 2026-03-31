@php
    if(empty($picture)){
        return;
    }
@endphp
<div class="card-background card-background_content-bottom high">
    <div class="card-background__background">
        <x-picture image-class="card-image__image" :attachments="$banner->translation_or_default->picture()"/>
    </div>
    <div class="card-background__content p-20">
        @if(!empty($title))
            <h3 class="white mb-10">{!! $title !!}</h3>
        @endif
        @if(!empty($description))
            <p class="text-body white mb-10">{!! $description !!}</p>
        @endif
        @if(!empty($button_caption) && !empty($button_link))
            @php
                $btnTarget = $banner->translation_or_default->button_target_blank === true ? '_blank' : '_self';
            @endphp
            <a class="button button_white button_text-button" href="{{ $button_link }}" target="{{ $btnTarget }}">
                {{ $button_caption }}
                <x-svg-use class="button__icon" slug="arrow-right"/>
            </a>
        @endif
    </div>
</div>
