@php
    /**
     * @var array $block
     */
    use Tech\Various\Content\Services\Editor\EditorBlockHelper;

    $marginClass = EditorBlockHelper::marginClasses($block);
@endphp

@if(!empty($block['data']['embed']))
    <div @class([
            'embed-container',
            $marginClass => !empty($marginClass)
        ])>
        <iframe
            src="{{ $block['data']['embed'] }}"
            width="100%"
            height="400px"
            {{--            width="{{ $block['data']['width'] }}"--}}
            {{--            height="{{ $block['data']['height'] }}"--}}
            allowfullscreen
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
        ></iframe>

        @if(!empty($block['data']['caption']))
            <div class="text-title mt-20">
                {!! html_entity_decode($block['data']['caption']) !!}
            </div>
        @endif
    </div>
@endif
