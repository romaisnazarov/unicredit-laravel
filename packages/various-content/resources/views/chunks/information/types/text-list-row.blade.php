<div class="card-detail {{ $classes ?? '' }}">
    <div class="row rg-15">
        @if(isset($title))
            <div class="col-4 col-3@xs">
                <div class="card-detail__left">
                    <p class="text-hero primary-k10">{{$title}}</p>
                </div>
            </div>
        @endif
        <div class="col-8 col-3@xs">
            <div class="card-detail__right">
                @if($list)
                    <{{ $list_tag }} @class(['list','border-bottom' => (bool)$line])>
                        @foreach($text as $item)
                            <li>{!! $item['text'] !!}</li>
                        @endforeach
                    </{{ $list_tag }}>
                @else
                    @foreach($text as $item)
                        <p class="text-body primary-k10">{!! $item['text'] !!}</p>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>
