<div class="tabs-info__content">
    @foreach($tab->getAttribute('items') as $item)
        @if(!$item->getAttribute('view_data') || !$item->getAttribute('view_data')->getData())
            @continue
        @endif

        @include($item->getAttribute('view_data')->getTemplate(), $item->getAttribute('view_data')->getData())
    @endforeach
</div>
