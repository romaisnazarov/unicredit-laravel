<ul class="list">
    @foreach($items as $item)
        <li>
            {!! html_entity_decode($item['content']) !!}
            @if(!empty($item['items']))
                @include('various-content::chunks.editor.list.unordered', ['items' => $item['items']])
            @endif
        </li>
    @endforeach
</ul>
