@php
    /**
     * @var array $block
     */
    use Tech\Various\Content\Services\Editor\EditorBlockHelper;

    $anchorId = EditorBlockHelper::getAnchorId($block);
@endphp
<h{{ $block['data']['level'] }} @class([
    'mb-40 mb-20@xs'
]) @if($anchorId) id="{{ $anchorId }}" @endif>
    {!! $block['data']['text'] !!}
</h{{ $block['data']['level'] }}>
