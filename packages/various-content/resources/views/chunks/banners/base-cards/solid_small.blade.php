<div class="card-banner card-banner_border-image-none card-banner_full-wrapper d-flex minH-[600px] minH-[539px]@xs">
    <x-picture image-class="card-banner__image" :attachments="$picture"/>
    <div class="card-banner__wrapper-main">
        <div class="card-banner__wrapper-text">
            @if(!empty($title))
                <h2 class="section-title white mb-15"> {!! $title !!}</h2>
            @endif
            @if(!empty($description))
                <p class="text-body primary-k3 mb-25">{!! $description !!}</p>
            @endif
            @if(!empty($button_caption) && !empty($button_link))
                @php
                    $btnTarget = $banner->translation_or_default->button_target_blank === true ? '_blank' : '_self';
                @endphp
                <a class="button button_white button_text-button card-banner__button" href="{{ $button_link }}"
                   target="{{ $btnTarget }}">
                    {{ $button_caption }}
                    <x-svg-use class="button__icon" slug="arrow-right"/>
                </a>
            @endif
        </div>
    </div>
</div>


