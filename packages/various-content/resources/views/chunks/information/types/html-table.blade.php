<div class="table">
    {!! $table !!}
</div>
@if(isset($disclaimer))
    @foreach($disclaimer as $value)
        <p class="text-disclaimer primary-k7 mt-10">
            <span class="primary-r1">{!! $value['num'] ??='' !!}</span>
            {!! $value['text'] !!}
        </p>
    @endforeach
@endif
