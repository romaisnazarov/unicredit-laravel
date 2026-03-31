@if($svg !== null)
    @if($encode === true)
        {{ $svg }}
    @else
        {!! $svg !!}
    @endif
@else
    {!! $slot !!}
@endif