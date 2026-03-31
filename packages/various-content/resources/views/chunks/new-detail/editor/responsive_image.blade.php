@php
    /**
     * @var array $block
     */
    use Tech\Various\Content\Services\Editor\EditorBlockHelper;

    $marginClass = EditorBlockHelper::marginClasses($block);
@endphp

@if(isset($block['data']['images']))
    <div @class([
            'responsive-image-container',
            $marginClass => !empty($marginClass)
        ])
         @if(!empty($block['data']['width']) || !empty($block['data']['height']))
             style="@if(!empty($block['data']['width']))width: {{ $block['data']['width'] }};@endif @if(!empty($block['data']['height']))height: {{ $block['data']['height'] }};@endif"
        @endif
    >
        <x-picture :attachments="$block['data']['images']"/>
    </div>
@endif
