@php
    if (empty($benefits)) {
        return;
    }
@endphp

<div class="card-long__wrapper-svg-text">
    @foreach($benefits as $item)
        <div class="card-long__wrapper-svg">
            <x-svg-use class="card-long__wrapper-svg-icon" :slug="$item['icon']"/>
            <div class="card-long__wrap-svg-text">
                @if(!empty($item['name']))
                    <p class="section-headline">{!! $item['name'] !!}</p>
                @endif
                @if(!empty($item['text']))
                    <p class="text-body mt-0">{!! $item['text'] !!}</p>
                @endif
            </div>
        </div>
    @endforeach
</div>
