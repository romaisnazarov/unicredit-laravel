<div class="check-list">
    <ul class="check-list__items">
        @foreach ($block['data']['items'] as $item)
            <li class="check-list__item">
                @if($item['checked'])
                    <span class="check-list__icon check-list__icon--checked">✓</span>
                @else
                    <span class="check-list__icon check-list__icon--unchecked">○</span>
                @endif
                <span class="check-list__text">{!! html_entity_decode($item['text']) !!}</span>
            </li>
        @endforeach
    </ul>
</div>
