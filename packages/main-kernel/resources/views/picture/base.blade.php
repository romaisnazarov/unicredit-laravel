<picture @if(!empty($class))class="{{ $class }}"@endif>
    @foreach($sources as $breakpoint => $attachment)
        @php
            $breakpointValue = \Tech\MainKernel\Enums\BreakpointEnum::fromName($breakpoint)?->value;
            $sourceMedia= $isMobileFirst ?? false
                ? "(min-width: " . ($breakpointValue + 1) . "px)"
                : "(max-width: {$breakpointValue}px)";
        @endphp
        <source media="{{ $sourceMedia }}" srcset="{{ $attachment->relative_url }}"/>
    @endforeach
    <x-image class="{{ $imageClass }}" :image="$image" />
</picture>
