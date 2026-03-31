@php
    /**
    * @var array $data
    * @var \Tech\Various\Content\Models\Benefits\Benefit $benefit
    * @var \Tech\Various\Content\Views\Settings\LongCardAndUniversalCardsSettings $settings
     */
    $benefit = $data['benefit'];
    $settings = $data['settings'];
    $benefitTranslation = $benefit->tod;
    $withButton = !empty($benefitTranslation['link']) && !empty($benefitTranslation['link_caption']);
    $withBottomCard = $withButton || !empty($benefitTranslation['benefits']);
    $headRowClasses = $settings->headRowClasses();
    $bodyCardsRowClasses = $settings->bodyCardsRowClasses();
    $longCardImagePosition = $settings->longCardImagePosition();
    $cardsTypeTemplate = $settings->templateByBodyCardType();
    $benefitsAfterText = $benefitTranslation['benefits_after_text'];
@endphp
<section @class(['universal-cards', $settings->sectionClasses()]) id="{{ hash('adler32', $data['id']) }}">
    <div class="container">
        <div @class([
                'row',
                'rg-40 rg-15@xs' => empty($bodyCardsRowClasses) && $benefit !== null,
                'universal-cards__row' => $benefit !== null,
                $bodyCardsRowClasses ?? ''
            ])>
            <div class="col-12 col-3@xs">
                <div class="card-long mb-5@xs">
                    <div class="row rg-25@xs">
                        <div @class([
                                    'col-6 col-3@xs',
                                    'order-1' => $longCardImagePosition->isRight(),
                                    'order-2 order-1@xs' => $longCardImagePosition->isLeft(),
                            ])>
                            <div class="card-long__wrapper">
                                <div class="card-long__part-top">
                                    @if(!empty($data['title']) && !$settings->isHidden())
                                        <h3 class="{{ !empty($headRowClasses) ? $headRowClasses : 'mb-15' }}">
                                            {!! $data['title'] !!}
                                        </h3>
                                    @endif
                                    @if(!empty($benefitTranslation->description))
                                        {!! $benefitTranslation->description !!}
                                    @endif
                                    @include('various-content::chunks.bullets.simple', [
                                        'data' => [
                                            'items'=> $benefit['benefits_tod'],
                                        ]
                                    ])
                                </div>
                                @if($withBottomCard)
                                    <div @class([
                                                "card-long__part-bottom" => $withButton,
                                                "mt-0" => $benefitsAfterText
                                            ])>
                                        @includeWhen($withButton, 'various-content::chunks.benefit.button')
                                    </div>
                                @endif
                            </div>
                        </div>
                        @if($benefitTranslation->picture() !== null)
                            <div @class([
                                    'col-6 col-3@xs',
                                    'order-1 order-2@xs' => $longCardImagePosition->isLeft(),
                                    'order-2' => $longCardImagePosition->isRight(),
                                    'card-long_min-h-380'
                            ])>
                                <x-picture class="card-long__picture" image-class="card-long__image border-radius-4" :attachments="$benefitTranslation->picture()"/>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            @include($cardsTypeTemplate, [
                 'data' => [
                     'items'=> $data['cards'],
                     'body_col_classes'=> $settings->bodyCardsColClasses(),
                     'body_card_classes'=> $settings->bodyCardsCardClasses(),
                     'card_template'=> $settings->bodyCardTemplate(),
                 ]
             ])
        </div>
    </div>
</section>
