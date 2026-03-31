@foreach($scripts as $script)
    @if($script->is_src)
        <script src="{{ $script->content }}" nonce="{{ $cspNonce ?? '' }}"></script>
    @else
        @php
            $content = preg_replace('/<(script|style)(\s*)(?![^>]*\bnonce=)/i', '<$1 nonce="' . ($cspNonce ?? '') . '" ', $script->content);
        @endphp
        {!! $content !!}
    @endif
@endforeach
