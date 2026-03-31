@php
    /**
     * @var array $data
     **/
    if (empty($apps)) {
        return;
    }

    $map = [
        'mobile_app_appstore_link' => [
            'title' => 'App Store',
            'icon' => 'app-store-button'
        ],
        'mobile_app_play_market_link' => [
            'title' => 'Google Play',
            'icon' => 'android-button'
        ],
        'mobile_app_huawei_link' => [
            'title' => 'App Gallery',
            'icon' => 'app-gallery-button'
        ],
    ];

$main_class = $main_class ?? '';
$caption_class = $caption_class ?? '';

@endphp


@foreach($map as $appLinkCode => $app)
    @if(!empty($apps[$appLinkCode]))
        <a @class(['tag-store', $main_class => !empty($main_class)])
           class="tag-store image-fullscreen__tag" href="{{ $apps[$appLinkCode] }}" target="_blank">
            <x-svg-use class="tag-store__icon" :slug="$app['icon']"/>
            <p @class(['text-label', $caption_class => !empty($caption_class)]) class="text-label">{{ $app['title'] }}</p>
        </a>
    @endif
@endforeach
