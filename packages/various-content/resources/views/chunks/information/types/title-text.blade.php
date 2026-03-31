@php
    $classes = $classes ?? null
@endphp
<p @class(["text-hero"=> !$classes, $classes])>
    {!! $text !!}
</p>
