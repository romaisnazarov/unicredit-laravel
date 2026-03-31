@php
    /**
     * @var array $block
     */
    use Tech\Various\Content\Services\Editor\EditorBlockHelper;

    $classes = EditorBlockHelper::getParagraphClasses($block);
    $anchorId = EditorBlockHelper::getAnchorId($block);
    $marginClass = EditorBlockHelper::marginClasses($block);

    $classes[] = $marginClass;
@endphp

@if(!empty($block['data']['text']))
    <p @class($classes) @if($anchorId) id="{{ $anchorId }}" @endif>
        {!! EditorBlockHelper::editorTextOrTippy($block['data']['text']) !!}
    </p>
@endif
