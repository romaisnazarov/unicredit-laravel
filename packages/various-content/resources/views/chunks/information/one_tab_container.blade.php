<div class="container">
    <div class="row rg-20">
        <div class="col-4 col-3@xs">
            <div class="card-detail__left">
                @foreach($info as $tab)
                    <h3 class="section-headline">{{$tab->getAttribute('tab')->getAttribute('tod')->getAttribute('title')}}</h3>
                @endforeach
            </div>
        </div>
        <div class="col-8 col-3@xs">
            @foreach($info as $tab)
                <div data-tab-content="{{$tab->getKey()}}">
                    <div class="card-detail__right">
                        @foreach($tab->getAttribute('items') as $item)
                            @if(!$item->getAttribute('view_data') || !$item->getAttribute('view_data')->getData())
                                @continue
                            @endif

                            @include($item->getAttribute('view_data')->getTemplate(), $item->getAttribute('view_data')->getData())
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
