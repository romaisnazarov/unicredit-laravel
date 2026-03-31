@props(['item', 'hasChildren' => false])

@php
    $isBold = $item['is_bold'];
    $isLink = $item['is_link'];
    $openInNewTab = ($item['target_blank'] ?? false) ? '_blank' : '_self';
    $tag = $isLink ? 'a' : 'div';
    $attrs = $isLink
        ? ['href' => $item['url'], 'rel' => 'tag', 'target' => $openInNewTab]
        : [];
@endphp

<{{ $tag }}
    @foreach($attrs as $attr => $value)
        {{ $attr }}="{{ $value }}"
    @endforeach
    @class([
        'navigation__group-link' => !$hasChildren,
        'navigation__group-name' => $hasChildren,
    ])>
    <x-svg-use class="navigation__group-name-icon" slug="{{ $item['icon'] }}"/>
    <p @class([
            'text-menu navigation__group-link-text' => !$isBold,
            'text-subtitle navigation__group-link-text' => $isBold,
        ])>
        {{ $item['translation_or_default']['title'] }}
    </p>
</{{ $tag }}>
