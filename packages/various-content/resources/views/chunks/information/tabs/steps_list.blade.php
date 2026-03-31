<div class="row rg-40 rg-15@xs">
    @foreach($tab->items as $item)
        @if(!$item->view_data || !$item->view_data->getData())
            @continue
        @endif

        @include($item->view_data->getTemplate(), $item->view_data->getData())
    @endforeach
</div>
