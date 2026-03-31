@php
    /**
    * @var $banner
     */
    $btnTarget = $banner->translation_or_default->button_target_blank === true ? '_blank' : '_self';
@endphp

<div class="card-offices">
    <div class="card-offices__content">
        <x-picture class="card-offices__picture" image-class="card-offices__image" :attachments="$picture"/>
        <div class="card-offices__info">
            @if(!empty($title))
                <h3 class="primary-k10 card-offices__heading">
                    {!! $title !!}
                </h3>
            @endif
            @if(!empty($button_caption) && !empty($button_link))
                <a class="button button_white card-offices__button mt-auto"
                   href="{{ $button_link }}"
                   target="{{ $btnTarget }}"
                >
                    {{ $button_caption }}
                </a>
            @endif
        </div>
    </div>
</div>
