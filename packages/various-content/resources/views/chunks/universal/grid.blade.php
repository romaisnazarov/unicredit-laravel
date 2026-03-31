@php
    /**
     * @var array $data
     * @var \Tech\Various\Content\Views\Settings\LongCardAndUniversalCardsSettings|null $settings
     * */
@endphp

<div @class([
        "card-grid",
        $settings->bodyCardsRowClasses() ?? '',
        $colGapClasses ?? ''
    ])>
    @foreach($data['items'] as $item)
        @php
            $titleClass = !empty($item['tod']['description']) ? "text-title" : "text-body";
        @endphp
        <div class="card-grid__grid-item">
            <div @class([
                    "card-simple p-25 p-15@xs bg-primary-k1",
                    $settings->bodyCardsCardClasses()
                ])>
                @if(!empty($item['icon']))
                    <x-svg-use class="card-simple__svg" slug="{{ $item['icon'] }}"/>
                @endif
                @if(!empty($item['tod']['title']))
                    <p class="{{ $titleClass }} mt-20">{!! $item['tod']['title'] !!}</p>
                @endif
                @if(!empty($item['tod']['description']))
                    <p class="text-body mt-10">{!! $item['tod']['description'] !!}</p>
                @endif
                @if(!empty($item['description_list_tod']))
                    <ul @class(['list', 'mb-10' => !empty($item['tod']['buttons'])])>
                        @foreach($item['description_list_tod'] as $descItem)
                            <li>
                                {!! $descItem !!}
                            </li>
                        @endforeach
                    </ul>
                @endif
                @if(!empty($item['tod']['buttons']))
                    @foreach($item['tod']['buttons'] as $btn)
                        @php
                            if (!empty($btn['target_blank'])) {
                                $btnTarget = (bool)$btn['target_blank'] === true ? '_blank' : '_self';
                                } else {
                                    $btnTarget = '_self';
                                }
                        @endphp
                        <a class="button button_text-button mt-auto mr-auto" href="{{ $btn['link'] }}"
                           target="{{ $btnTarget }}">{!! $btn['name'] !!}
                            <x-svg-use class="button__icon" slug="arrow-right"/>
                        </a>
                    @endforeach
                @endif
            </div>
        </div>
    @endforeach
</div>
