@php
    use Tech\Various\Content\Services\Editor\EditorBlockHelper;
@endphp

<ul class="list">
    @foreach($items as $item)
        <li>
            {!! EditorBlockHelper::editorTextOrTippy($item['content']) !!}
            @if(!empty($item['items']))
                @include('various-content::chunks.new-detail.editor.list.unordered', ['items' => $item['items']])
            @endif
        </li>
    @endforeach
</ul>
