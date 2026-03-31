<div class="bank-branch-item {{ $classes ?? '' }}">
    <div class="row">
        @if(isset($title))
            <div class="col-4 col-3@xs">
                <div class="card-detail__left">
                    <h3 class="section-headline mb-20@xs bank-branch-item__city">{{$title}}</h3>
                </div>
            </div>
        @endif
        <div class="col-8 col-3@xs">
            @if($list)
                <{{ $list_tag }} @class(['list','border-bottom' => (bool)$line])>
                    @foreach($text as $item)
                        <li>{!! $item['text'] !!}</li>
                    @endforeach
                </{{ $list_tag }}>
            @else
                @foreach($text as $item)
                    <p class="text-body {{implode(' ', $item['classes']??=[])}}">{!! $item['text'] !!}</p>
                @endforeach
            @endif
       </div>
    </div>
</div>

