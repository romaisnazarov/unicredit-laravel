@php
    $title = '';
        foreach($tab->getAttribute('items') as $item) {
            if ($item->getAttribute('type') == 'title') {
                $title = $item->getAttribute('view_data')->getData()['text'];
            }
        }
@endphp

<div class="tabs-features__content">
    <div class="card-detail">
        <div class="tabs-features__list">

            @foreach($tab->getAttribute('items') as $item)
                @if(!$item->getAttribute('view_data') || !$item->getAttribute('view_data')->getData() || $item->getAttribute('type') == 'title')
                    @continue
                @endif

                @include($item->getAttribute('view_data')->getTemplate(), $item->getAttribute('view_data')->getData())
            @endforeach

        </div>
    </div>
</div>
