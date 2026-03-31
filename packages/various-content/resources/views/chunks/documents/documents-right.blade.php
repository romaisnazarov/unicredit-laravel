<div class="documents">
    <div class="container">
        <div class="row rg-20">
            <div class="col-4 col-3@xs">
                <div class="card-detail__left">
                </div>
            </div>
            <div class="col-8 col-3@xs">
                <div class="documents__list">
                    @foreach($documents as $document)
                        @php
                            $attachment = reset($document['tod']['attachments']);
                            $originalName = $attachment['original_name'] ?? null;
                        @endphp
                        <div @class([
                                "document documents__item",
                                "pt-0" => $loop->first
                            ])>
                            <a class="document__link"
                               href="{{ $originalName ? url('/documents/' . rawurlencode($originalName)) : ($attachment['url'] ?? '#') }}"
                               target="_blank">
                                <x-svg-use class="document__svg" slug="{{ $attachment['extension'] }}"/>
                                <div class="document__info">
                                    <p class="text-body document__name">{{ $document['tod']['title'] }}</p>
                                    <p class="text-disclaimer primary-k7 document__size">{{ $attachment['human_size'] ?? '' }}</p>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
