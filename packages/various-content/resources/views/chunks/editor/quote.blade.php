@php
    /**
     * @var array $block
     */
    use Tech\Various\Content\Services\Editor\EditorBlockHelper;

    $marginClass = EditorBlockHelper::marginClasses($block);
@endphp

<div @class([
        'news-content__wrap-quote',
        $marginClass => !empty($marginClass)
    ])>
    <p class="text-body">{!! $block['data']['text'] !!}</p>
    <p>{!! $block['data']['caption'] !!}</p>
</div>
