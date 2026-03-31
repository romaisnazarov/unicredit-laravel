@php
    use Tech\Various\Content\Services\Editor\EditorBlockHelper;
@endphp

<ol start="{{$meta['start'] ?? 1}}" class="list">
    @foreach($items as $item)
        <li>
            {!! EditorBlockHelper::editorTextOrTippy($item['content']) !!}
            @if(!empty($item['items']))
                @include('various-content::chunks.new-detail.editor.list.ordered', ['items' => $item['items']])
            @endif
        </li>
    @endforeach
</ol>

