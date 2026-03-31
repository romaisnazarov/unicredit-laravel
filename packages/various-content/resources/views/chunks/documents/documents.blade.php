<div class="documents">
    <div class="documents__list">
        @if(!empty($documents))
            @foreach($documents as $document)
                @php
                    $attachment = reset($document['tod']['attachments']);
                @endphp
                <div @class([
                    "document documents__item",
                    "pt-0" => $loop->first,
                    "pt-25 pt-5@xs" => $isFirstTabItem ?? false
                ])>
                @php
                    $originalName = $attachment['original_name'] ?? null;
                @endphp
                <a class="document__link"
                   href="{{ $originalName ? url('/documents/' . rawurlencode($originalName)) : ($attachment['url'] ?? '#') }}"
                   target="_blank">
                        <x-svg-use class="document__svg" slug="{{ $attachment['extension'] }}"/>
                        <div class="document__info">
                            <p class="text-body document__name">{!! $document['tod']['title'] !!}</p>
                            <p class="text-disclaimer primary-k7 document__size">{{ $attachment['human_size'] ?? '' }}</p>
                        </div>
                    </a>
                </div>
            @endforeach
        @else
            <p>Документы отсутствуют</p>
        @endif
    </div>
</div>
