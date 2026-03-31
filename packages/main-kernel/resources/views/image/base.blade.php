@if($image?->relative_url !== null)
     <img @if(!empty($class)) class="{{ $class }}" @endif src="{{ $image->relative_url }}" alt="{{ $image->alt ?: $image->description }}" loading="lazy" decoding="async" />
@elseif(!empty($imagePath))
     <img @if(!empty($class)) class="{{ $class }}" @endif src="{{ $imagePath }}" alt="{{ $alt }}" loading="lazy"  decoding="async" />
@endif