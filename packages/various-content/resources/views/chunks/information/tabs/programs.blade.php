<div class="tabs-features__content">
    @foreach($tab->items as $item)
        @if(!$item->view_data || !$item->view_data->getData())
            @continue
        @endif

        @include($item->view_data->getTemplate(), [
            ...$item->view_data->getData(),
            'isTabContent' => true
        ])
    @endforeach
</div>
