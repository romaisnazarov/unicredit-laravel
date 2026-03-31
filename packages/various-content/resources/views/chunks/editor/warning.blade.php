@php
    /**
     * @var array $block
     */
    use Tech\Various\Content\Services\Editor\EditorBlockHelper;

    $marginClass = EditorBlockHelper::marginClasses($block);
@endphp

<div @class([
        'card-info',
        $marginClass => !empty($marginClass)
    ])>
    <div class="card-info__top">
        <x-svg-use class="card-info__top-icon mt-15" slug="svg-info"/>
        <p class="text-title">{!! $block['data']['title'] !!}</p>
    </div>
    <div class="card-info__bottom pl-40 pl-0@xs">
        <p class="text-body">{!! $block['data']['message'] !!}</p>
    </div>
</div>
