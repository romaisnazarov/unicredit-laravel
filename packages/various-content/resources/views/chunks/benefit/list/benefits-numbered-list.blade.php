@php
    if (empty($benefits)) {
        return;
    }
@endphp

<div class="card-long__wrapper-svg-text mt-40 mt-20@xs">
    @foreach($benefits as $item)
        <div class="card-long__wrapper-svg @if(!$loop->last) mb-10 @endif">
            <x-svg-use class="card-long__wrapper-svg-icon" :slug="$item['icon']"/>
            <div class="card-long__wrap-svg-text">
                @if(!empty($item['name']))
                    <p class="text-hero">{!! $item['name'] !!}</p>
                @endif
                @if(!empty($item['text']))
                    <p class="text-body">{!! $item['text'] !!}</p>
                @endif
            </div>
        </div>
    @endforeach
</div>
