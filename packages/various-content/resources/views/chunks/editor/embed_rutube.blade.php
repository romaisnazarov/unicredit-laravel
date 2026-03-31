@php
    /**
     * @var array $block
     */
    use Tech\Various\Content\Services\Editor\EditorBlockHelper;

    $marginClass = EditorBlockHelper::marginClasses($block);
@endphp

<div @class([
        'embed-container',
        $marginClass => !empty($marginClass)
    ])>
    <iframe
        width="100%"
        height="400px"
        class="{{ $block['data']['class'] }}"
        src="{{ $block['data']['url'] }}"
        allowfullscreen
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
    ></iframe>
</div>
