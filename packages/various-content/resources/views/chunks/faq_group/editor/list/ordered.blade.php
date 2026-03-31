<ol start="{{$meta['start'] ?? 1}}" class="list">
    @foreach($items as $item)
        <li>
            {!! html_entity_decode($item['content']) !!}
            @if(!empty($item['items']))
                @include('various-content::chunks.editor.list.ordered', ['items' => $item['items']])
            @endif
        </li>
    @endforeach
</ol>
