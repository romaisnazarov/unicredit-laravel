@foreach($buttons as $btn)
    @if (isset($btn['type']) && $btn['type'] == 'button')
        <button class="button {{ $btn['class'] }}">
            {!! $btn['name'] !!}
        </button>
    @else
        @php
            if (!empty($btn['target_blank'])) {
                $btnTarget = (bool)$btn['target_blank'] === true ? '_blank' : '_self';
                } else {
                    $btnTarget = '_self';
                }
        @endphp
        <a class="button {{ $btn['class'] ?? "button_text-button" }}" href="{{$btn['link']}}" target="{{ $btnTarget }}">
            {!! $btn['name'] !!}
            <x-svg-use class="button__icon" slug="arrow-right"/>
        </a>
    @endif
@endforeach
