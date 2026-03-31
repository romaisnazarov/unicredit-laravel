<div class="card-banner {{$gradientClass ?? ''}}">
    <x-picture image-class="card-banner__image" :attachments="$picture"/>
    <div class="card-banner__wrapper-main">
        <div class="card-banner__wrapper-text">
            @if(!empty($title))
                <h2 class="section-title white mb-15">{!! $title !!}</h2>
            @endif
            @if(!empty($description))
                <div class="text-body primary-k3 mb-25">{!! $description !!}</div>
            @endif
            @if(!empty($button_link) && !empty($button_caption))
                @php
                    $btnTarget = $banner->translation_or_default->button_target_blank === true ? '_blank' : '_self';
                @endphp
                <a class="button button_white button_text-button card-banner__button" href="{{ $button_link }}"
                   target="{{ $btnTarget }}">
                    {!! $button_caption !!}
                    <x-svg-use class="button__icon" slug="arrow-right"/>
                </a>
            @endif
        </div>

        @if(!empty($with_app) && !empty($contentSettings))
            @if($contentSettings['mobile_app_qr_picture'] !== null)
                <div class="card-banner__wrapper-download">
                    <x-image class="card-banner__image-download" :image="$contentSettings['mobile_app_qr_picture']"/>
                    @if(!empty($contentSettings['mobile_app_qr_title']))
                        <p class="text-label white">{!! $contentSettings['mobile_app_qr_title'] !!}</p>
                    @endif
                </div>
            @endif
            <div class="card-banner__wrapper-store">
                @include('various-content::chunks.apps.base', [
                    'apps' => $contentSettings,
                ])
            </div>
        @elseif(!empty($icon_setting))
            @if(empty($icon_text))
                <x-image class="card-banner__image-icon" :image="$icon_setting"/>
            @else
                <div class="card-banner__wrapper-download">
                    <x-image class="card-banner__image-download" :image="$icon_setting"/>
                    <p class="text-label white">{!! $icon_text !!}</p>
                </div>
            @endif
        @endif
    </div>
</div>
