@php
    /**
     * @var \Illuminate\Support\Collection $items
     * */

    $chunkItems = $items->chunk(3);
@endphp

@foreach($chunkItems as $chunk)
    <div class="col-6 col-3@xs">
        <div class="offers__wrapper">
            @foreach($chunk as $item)
                @php
                    $btn = null;
                    $firstBtnKey = array_key_last($item['translation_or_default']['buttons'] ?? []);
                    if ($firstBtnKey) {
                        $btn = $item['translation_or_default']['buttons'][$firstBtnKey];
                    }
                @endphp

                <div class="offers__item">
                    <p class="text-title mb-10">{{ $item['translation_or_default']['title'] }}</p>
                    <p class="text-body">{!! $item['translation_or_default']['description'] !!}</p>
                    @if($btn)
                        <a class="button button_text-button offers__btn" href="{{ $btn['url'] }}">
                            {{$btn['name']}}
                            <x-svg-use class="button__icon" slug="arrow-right"/>
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@endforeach

