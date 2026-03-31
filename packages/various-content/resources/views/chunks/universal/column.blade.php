@php
    /**
     * @var array $data
     * */

if (empty($data['items'])) {
    return;
}
$items = $data['items'];
$cardTemplate = $data['card_template'] ?? null;
$makeColumns = \Tech\Various\Content\Enums\Universal\UniversalCardTypeTemplate::COLUMN->value;
$isGrayCardTemplate = $cardTemplate === \Tech\Various\Content\Enums\Universal\UniversalCardItemTemplate::GRAY->value;
$columns = isset($data['count_columns']) ? (int) $data['count_columns'] : 3; //todo: убрать позже
$bodyColClasses = $data['body_col_classes'] ?? null;
$bodyCardClasses = $data['body_card_classes'] ?? null;
@endphp

@foreach($items as $item)
    <div
    @if (!$makeColumns)
        @class(['col-6 col-3@xs' => empty($bodyColClasses) && $columns === 2,
            'col-4 col-3@xs' => empty($bodyColClasses) && $columns === 3,
            $bodyColClasses => !empty($bodyColClasses),])
        @else
        @class(['col-4 col-3@xs col-8@sm offset-0@xs',
       'offset-4@sm'=> $loop->iteration == 2,
       'offset-4'=> $loop->iteration == 3,
       'offset-4@sm'=> $loop->iteration == 4,])
        @endif>
        <div @class([
                'card-simple',
                'bg-primary-k1 p-15@xs p-25' => $isGrayCardTemplate,
                'minH-[265px] minH-[259px]@xs' => $isGrayCardTemplate && empty($bodyCardClasses) && !empty($item['icon']) && empty($item['tod']['buttons']),
                'minH-[170px] minH-[129px]@xs' => $isGrayCardTemplate && empty($bodyCardClasses) && empty($item['icon']) && empty($item['tod']['buttons']),
                'minH-[326px] minH-[300px]@xs'=> $isGrayCardTemplate && empty($bodyCardClasses) && !empty($item['icon']) && !empty($item['tod']['buttons']),
                 $bodyCardClasses => !empty($bodyCardClasses),
                ])>
            @if(!empty($item['icon']))
                <x-svg-use class="card-simple__svg" slug="{{ $item['icon'] }}"/>
            @endif
            @if(!empty($item['tod']['title']))
                <p @class([
                              'text-hero mb-10',
                              'mt-20' => $isGrayCardTemplate,
                            ])>{!! $item['tod']['title'] !!}</p>
            @endif
            @if(!empty($item['tod']['description']))
                <p @class([
                            'text-body',
                            'mb-10' => !empty($item['tod']['description_list']) || !empty($item['tod']['buttons'])
                        ])
                >{!! $item['tod']['description'] !!}</p>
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
