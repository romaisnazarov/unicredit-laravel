@php
    $classes = $classes ?? null
@endphp
<p @class(["section-headline mt-80 mt-60@xs mb-40 mb-20@xs", $classes])>
    {!! $text !!}
</p>
