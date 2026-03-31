@php
    /**
     * @var \Illuminate\Support\Collection $items
     * */
    $countItems = count($items);
@endphp

@foreach($items as $item)
    @php
        $buttons = $item['translation_or_default']['buttons'];
    @endphp
    <div @if($countItems === 1) class="col-12 col-3@xs" @else class="col-6 col-3@xs" @endif>
        <div class="offers__wrapper-img">
            <x-picture class="offers__picture" image-class="offers__image" :attachments="$item->translation_or_default->picture()"/>
            <div class="card-banner__wrapper-text">
                <p class="section-title white mb-15">{{  html_entity_decode($item['translation_or_default']['title'])}}</p>
                <p class="text-body primary-k3 mb-25">{{  html_entity_decode($item['translation_or_default']['description'])}}</p>
                <div class="offers__wrapper-btn">
                    @foreach($buttons ?? [] as $btn)
                        <a @class([
                            'button',
                            'button_text-button',
                            'card-banner__button',
                            'button_white' => $loop->last
                        ]) href="{{ $btn['url'] }}">
                            {{ $btn['name'] }}
                            <x-svg-use class="button__icon" slug="arrow-right"/>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endforeach
