@php
    /**
    * @var array $data
    * @var \Tech\Various\Content\Models\Benefits\Benefit $benefit
    * @var \Tech\Various\Content\Views\Settings\LongCardAndUniversalCardsSettings|null $settings
     */

    $benefit = $data['benefit'];
    $settings = $data['settings'];
    $benefitTranslation = $benefit->tod;
    $benefitContent = $benefitTranslation?->content ?  json_decode($benefitTranslation->content, true) : null;
    $withButton = !empty($benefitTranslation->link) && !empty($benefitTranslation->link_caption);
    $withTitle = $benefitTranslation->with_title;
    $headRowClasses = $settings?->headRowClasses();
    $longCardImagePositionMobile = $settings->longCardImagePositionMobile();
    $benefitPositionSm = $settings->longCardImagePositionSm();
    $longCardImageTemplate = $settings->longCardImageTemplate();
    $cardsTypeTemplate = $settings->templateByBodyCardType();
    $withTitleAndText = $settings->longCardWithTitleAndText();
@endphp

<section @class(["universal-cards", $settings?->sectionClasses()]) id="{{ hash('adler32', $data['id']) }}">
    <div class="container">
        @if(!$settings->isHidden())
            <div @class([
                    'row',
                    'mb-40 mb-20@xs' => empty($headRowClasses),
                    $headRowClasses => !empty($headRowClasses)
                ])>
                <div class="col-12">
                    <h3 class="section-headline universal-cards__heading">{!! $data['title'] !!}</h3>
                </div>
            </div>
        @endif
        <div @class([
                "row rg-40 rg-20@xs universal-cards__row",
                "flex-direction-column-reverse@xs" => $longCardImagePositionMobile->isBottom()
            ])>
            <div class="col-6 col-3@xs">
                @include($longCardImageTemplate)
            </div>
            <div @class([
                "col-6 col-3@xs",
                "d-flex flex-wrap " . $settings->bodyCardsRowClasses() => !empty($settings->bodyCardsRowClasses())
            ])>
                @if($withTitleAndText)
                    @if($benefitTranslation['title'])
                        <h3 class="section-headline mb-15">{!! $benefitTranslation['title'] !!}</h3>
                    @endif
                    @if($benefitContent)
                        @foreach($benefitContent['blocks'] as $content)
                            @include('various-content::chunks.editor.' . $content['type'], ['block' => $content])
                        @endforeach
                    @elseif($benefitTranslation['description'])
                        <div @class(["text-body", "mb-40 mb-20@xs" => !$withButton || !empty($benefitTranslation['benefits'])])>
                            {!! $benefitTranslation['description'] !!}
                        </div>
                    @endif
                @endif
                @include($cardsTypeTemplate, [
                    'data' => [
                        'items'=> $data['cards'],
                        'body_col_classes'=> $settings->bodyCardsColClasses(),
                        'body_card_classes'=> $settings->bodyCardsCardClasses(),
                        'body_card_row_classes' => $settings->bodyCardsRowClasses(),
                        'card_template'=> $settings->bodyCardTemplate(),
                    ]
                ])
            </div>
        </div>
    </div>
</section>
