@php
    $title = '';
        foreach($tab->getAttribute('items') as $item) {
            if ($item->getAttribute('type') == 'title') {
                $title = $item->getAttribute('view_data')->getData()['text'];
            }
        }
@endphp

<div class="tabs-data__content">
    <div class="card-detail">
        <div class="row rg-20">
            <div class="col-4 col-3@xs">
                <div class="card-detail__left">
                    <p class="h3">{!! $title !!}</p>
                </div>
            </div>
            <div class="col-8 col-3@xs">
                <div class="card-detail__right">
                    @foreach($tab->getAttribute('items') as $item)
                        @if(!$item->getAttribute('view_data') || !$item->getAttribute('view_data')->getData() || $item->getAttribute('type') == 'title')
                            @continue
                        @endif

                        @include($item->getAttribute('view_data')->getTemplate(), $item->getAttribute('view_data')->getData())
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
