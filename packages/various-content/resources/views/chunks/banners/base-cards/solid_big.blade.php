@php
    if(empty($picture)){
        return;
    }
@endphp
<div class="card-banner card-banner_between d-flex minH-[578px] minH-[420px]@xs">
    <x-picture image-class="card-banner__image" :attachments="$banner->translation_or_default->picture()"/>
    <div class="card-banner__wrapper-main w-100@xs">
        <div class="card-banner__wrapper-text">
            <div>
                @if(!empty($title))
                    <p class="text-hero white">{!! $title !!}</p>
                @endif
                @if(!empty($description))
                    <p class="text-body white mt-10">{!! $description !!}</p>
                @endif
            </div>

            @if(!empty($button_caption) && !empty($button_link))
                @php
                    $btnTarget = $banner->translation_or_default->button_target_blank === true ? '_blank' : '_self';
                @endphp
                <a class="button button_white card-banner__button w-100@xs" href="{{ $button_link }}"
                   target="{{ $btnTarget }}">{{ $button_caption }}</a>
            @endif
        </div>
    </div>
</div>
