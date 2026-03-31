@php
    /**
     * @var array $data
     * */

    use Tech\MainKernel\Services\Short;
    if (empty($data['items'])) {
        return;
    }

    $items = $data['items'];
    $cardTemplate = $data['card_template'];
    $isGrayParentTemplate = !empty($data['parent_template_gray']);
    $isGrayCardTemplate = $cardTemplate === \Tech\Various\Content\Enums\Universal\UniversalCardItemTemplate::GRAY->value;
    $isWhiteCardTemplate = $cardTemplate === \Tech\Various\Content\Enums\Universal\UniversalCardItemTemplate::WHITE->value;
    $isTransparentCardTemplate = $cardTemplate === \Tech\Various\Content\Enums\Universal\UniversalCardItemTemplate::TRANSPARENT->value;
    $isWithImageCardTemplate = $cardTemplate === \Tech\Various\Content\Enums\Universal\UniversalCardItemTemplate::WITH_IMAGE->value;
    $isSimpleCardTextTemplate = $cardTemplate === \Tech\Various\Content\Enums\Universal\UniversalCardItemTemplate::SIMPLE_CARD_TEXT->value;
    $bodyColClasses = $data['body_col_classes'] ?? '';
    $showTitle = $data['show_title'] ?? false;
    $bodyCardClasses = $data['body_card_classes'] ?? '';
    $bodyCardRowClasses = $data['body_card_row_classes'] ?? '';
    $cardPadding = !empty($data['body_card_padding_classes']) ? $data['body_card_padding_classes'] : 'p-25 p-15@xs';
    $cardTitlePositionBottom = $data['card_title_position_bottom'] ?? false;
@endphp

@foreach($items as $item)
    @php
        if ($item['tod']['title'] == 'NULL') {
            $item['tod']['title'] = $item['tod']['description'];
            unset($item['tod']['description']);
            }
    @endphp
    <div @class([
            $bodyColClasses => !empty($bodyColClasses),
        ])>
        <div @class([
                    'card-text' => $isSimpleCardTextTemplate,
                    'card-simple' => !$isWithImageCardTemplate && !$isSimpleCardTextTemplate,
                    'card-news' => $isWithImageCardTemplate,
                    'bg-white' => $isGrayParentTemplate && !$isGrayCardTemplate || $isWhiteCardTemplate,
                    'bg-primary-k1' => $isGrayCardTemplate,
                     $bodyCardClasses => !empty($bodyCardClasses),
                     $cardPadding => !empty($cardPadding),
                     'min-h-[0px]' => empty($item['tod']['buttons']) && $isTransparentCardTemplate
                ])>
            @if($isWithImageCardTemplate)
                <x-picture class="card-news__picture" image-class="card-news__image"
                           :attachments="$item['tod']->picture()"/>
            @endif
            @if(!empty($item['icon']))
                <x-svg-use class="card-simple__svg" slug="{{ $item['icon'] }}"/>
            @endif
            @if(!empty($item['tod']['title']))
                <p @class([
                        'text-title' => $isGrayCardTemplate || $isGrayParentTemplate || (empty($item['tod']['description']) && $isWhiteCardTemplate) && !$isSimpleCardTextTemplate,
                        'text-subtitle' => $isSimpleCardTextTemplate,
                        'section-headline' => !$isGrayCardTemplate && !$isGrayParentTemplate,
                        'mb-10' => !empty($item['tod']['description']) || !empty($item['tod']['description_list']),
                        'mb-15 card-news__title' => $isWithImageCardTemplate,
                        'mt-20' => $isWithImageCardTemplate || !empty($item['icon']) && $cardTitlePositionBottom === false,
                        'mt-auto' => $cardTitlePositionBottom === true
                    ])>{!! Short::tippy($item['tod']['title']) !!}</p>
            @endif
            @if(!empty($item['tod']['description']))
                <p @class([
                        'text-body',
                        'mb-10' => !empty($item['tod']['description_list']),
                        'mt-20' => empty($item['tod']['title']),
                        'card-news__text' => $isWithImageCardTemplate,
                    ])
                >{!! Short::tippy($item['tod']['description']) !!}</p>
            @endif
            @if(!empty($item['description_list_tod']))
                <ul @class([
                        'list',
                        'mb-10' => !empty($item['tod']['buttons']),
                    ])>
                    @foreach($item['description_list_tod'] as $descItem)
                        <li>
                            {!! Short::tippy($descItem) !!}
                        </li>
                    @endforeach
                </ul>
            @elseif(!empty($item['tod']['description_list']))
                    <ul @class([
                        'list',
                        'mb-10' => !empty($item['tod']['buttons']),
                    ])>
                        @foreach($item['tod']['description_list'] as $descItem)
                            <li>
                                {!! Short::tippy($descItem['text']) !!}
                            </li>
                        @endforeach
                    </ul>
            @endif
            @if(!empty($item['tod']['post_description']) && !empty($item['description_list_tod'] ?? $item['tod']['description_list']))
                <p @class([
                        'text-body mt-15',
                        'card-news__text' => $isWithImageCardTemplate,
                    ])
                >{!! Short::tippy($item['tod']['post_description']) !!}</p>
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
                    <div class="card-simple__wrapper-button">
                        <a class="button button_text-button card-simple__button" href="{{ $btn['link'] }}"
                           target="{{ $btnTarget }}">{!! $btn['name'] !!}
                            <x-svg-use class="button__icon" slug="arrow-right"/>
                        </a>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
@endforeach
