@php
    $withButtons = !empty($data['buttons']);
    $buttonsPlace = $data['settings']['buttons_place'] ?? 'bottom';
    $buttonsClass = $data['settings']['buttons_class'] ?? null;
    $buttonsAfterContent = $withButtons && $buttonsPlace === 'after_content';
    $buttonsBottom = $withButtons && $buttonsPlace === 'bottom';
@endphp
<div class="card-feature__{{ $data['position_name'] }}-top">
    @if(!empty($data['title']))
        <h3 class="section-headline mb-20">{!! $data['title'] !!}</h3>
    @endif
    @if(!empty($data['description']))
        <p class="text-body">{!! $data['description'] !!}</p>
    @endif
    @if(!empty($data['content']))
        @include('various-content::chunks.content-constructor.base', [
            'data' => ['content' => $data['content']]
        ])
    @endif
    @if($buttonsAfterContent)
        @foreach($data['buttons'] as $btn)
            <a @class([
                    "button button_text-button",
                    $buttonsClass => isset($buttonsClass)
                ]) href="{{ $btn['url'] }}">{{ $btn['name'] }}
                <x-svg-use class="button__icon" slug="arrow-right"/>
            </a>
        @endforeach
    @endif
</div>
@if($buttonsBottom)
    <div class="card-feature__{{ $data['position_name'] }}-bottom">
        @foreach($data['buttons'] as $btn)
            @php
                if (!empty($btn['target_blank'])) {
                    $btnTarget = (bool)$btn['target_blank'] === true ? '_blank' : '_self';
                    } else {
                        $btnTarget = '_self';
                    }
            @endphp
            <a @class([
                    "button button_text-button",
                    $buttonsClass => isset($buttonsClass)
                ]) href="{{ $btn['url'] }}" target="{{ $btnTarget }}">{{ $btn['name'] }}
                <x-svg-use class="button__icon" slug="arrow-right"/>
            </a>
        @endforeach
    </div>
@endif
