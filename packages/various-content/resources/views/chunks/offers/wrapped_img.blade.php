@foreach($items as $item)
    @php
        $buttons = $item['translation_or_default']['buttons'];
        $isLinks = !empty($category['translation_or_default']['data']['buttons_is_links']) && (bool)$category['translation_or_default']['data']['buttons_is_links'];
    @endphp
    <div class="col-6 col-3@xs">
        <div class="offers__wrapper-img">
            @if(!$isLinks)
                <x-picture class="offers__picture" image-class="offers__image"
                           :attachments="$item->translation_or_default->picture()"/>
                <div class="offers__wrapper-text">
                    <p class="text-hero white">{{$item['translation_or_default']['title']}}</p>
                    @if(!empty($item['translation_or_default']['description']))
                        <p class="text-body primary-k3 mt-15">{{$item['translation_or_default']['description']}}</p>
                    @endif
                </div>
                <div class="offers__wrapper-btn">
                    @foreach($buttons ?? [] as $btn)
                        <a @class([
                            'button',
                            'w-100@xs',
                            'button_white' => $loop->last
                        ]) href="{{ $btn['url'] }}">
                            {{ $btn['name'] }}
                        </a>
                    @endforeach
                </div>
            @else
                <x-picture class="offers__picture" image-class="offers__image"
                           :attachments="$item->translation_or_default->picture()"/>
                <div class="offers__wrapper-text">
                    <p class="text-hero white">{{$item['translation_or_default']['title']}}</p>
                    @if(!empty($item['translation_or_default']['description']))
                        <p class="text-body primary-k3 mt-15">{{$item['translation_or_default']['description']}}</p>
                    @endif
                    @foreach($buttons ?? [] as $btn)
                        <a class="button button_text-button offers__btn button_white" href="{{ $btn['url'] }}">
                            {{ $btn['name'] }}
                            <x-svg-use class="button__icon" slug="arrow-right"/>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endforeach
