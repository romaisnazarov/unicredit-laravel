<div class="card-app">
    <div class="card-app__content">
        @if(!empty($title))
            <h2 class="section-title white card-app__heading">
                {!! $title !!}
            </h2>
        @endif
        <x-image class="card-app__image-qr" :image="$contentSettings['mobile_app_qr_picture']"/>
        <div class="card-app__tags">
            @if(isset($contentSettings['mobile_app_appstore_link']))
                <a class="tag-store card-app__tag" href="{{ $contentSettings['mobile_app_appstore_link'] }}" target="_blank">
                    <x-svg-use class="tag-store__icon-svg" slug="app-store-button"/>
                    <p class="text-label card-app__tag-text">App Store</p>
                </a>
            @endif
            @if(isset($contentSettings['mobile_app_play_market_link']))
                <a class="tag-store card-app__tag" href="{{ $contentSettings['mobile_app_play_market_link'] }}"
                   target="_blank">
                    <x-svg-use class="tag-store__icon-svg" slug="android-button"/>
                    <p class="text-label card-app__tag-text">Google Play</p>
                </a>
            @endif
            @if(isset($contentSettings['mobile_app_huawei_link']))
                <a class="tag-store card-app__tag" href="{{ $contentSettings['mobile_app_huawei_link'] }}" target="_blank">
                    <x-svg-use class="tag-store__icon-svg" slug="app-gallery-button"/>
                    <p class="text-label card-app__tag-text">App Gallery</p>
                </a>
            @endif
        </div>
        @if(!empty($picture))
            <div class="card-app__image-wrap">
                <x-picture image-class="card-app__image" :attachments="$picture"/>
            </div>
        @endif
    </div>
</div>
