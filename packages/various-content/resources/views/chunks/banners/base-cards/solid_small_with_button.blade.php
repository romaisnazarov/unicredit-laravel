<div class="card-banner card-banner_border-image-none card-banner_between d-flex minH-[578px] minH-[420px]@xs">
    <x-picture image-class="card-banner__image" :attachments="$picture"/>
    <div class="card-banner__wrapper-main">
        <div class="card-banner__wrapper-text card-banner__wrapper-text_max-width-100">
            <div class="card-banner__wrapper-text-inner">
                @if(!empty($title))
                    <h3 class="section-headline white mb-15"> {!! $title !!}</h3>
                @endif
                @if(!empty($description))
                    <p class="text-body white">{!! $description !!}</p>
                @endif
            </div>

            @if(!empty($button_caption) && !empty($button_link))
                @php
                    $btnTarget = $banner->translation_or_default->button_target_blank === true ? '_blank' : '_self';
                @endphp
                <a class="button button_white w-100@xs card-banner__button" href="{{ $button_link }}"
                   target="{{ $btnTarget }}">
                    {{ $button_caption }}
                </a>
            @endif
        </div>
    </div>
</div>


