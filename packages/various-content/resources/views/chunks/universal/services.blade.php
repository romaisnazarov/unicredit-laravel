@php
    /**
    * @var array $data
    * @var \Tech\Various\Content\Views\Settings\LongCardAndUniversalCardsSettings|null $settings
    */
@endphp

<div class="services__items">
    @foreach($data['items'] as $item)
        @php
            $link = !empty($item['tod']['buttons']) ? collect($item['tod']['buttons'])->pluck('link')->filter()->first() : '#';
        @endphp
        <a class="services__item minH-[130px] {{ $settings->bodyCardsCardClasses() }}" href="{{ $link }}">
            <div>
                @if(!empty($item['tod']['title']))
                    <p class="text-hero mb-10">{!! $item['tod']['title'] !!}</p>
                @endif
                @if(!empty($item['tod']['description']))
                    <p class="text-body">{!! $item['tod']['description'] !!}</p>
                @endif
            </div>
            @if(!empty($item['icon']))
                <button class="services__link">
                    <x-svg-use class="services__arrow" slug="{{ $item['icon'] }}"/>
                </button>
            @endif
        </a>
    @endforeach
</div>
