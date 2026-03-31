@php
    /**
     * @var array $data
     * */
    $title = $data['title'];
    $description = $data['description'];
    $cards = $data['cards'];
    $translationData = $data['content'] ?? [];

    /** @var \Tech\Various\Content\Views\Settings\UniversalListSettings|null $settings */
    $settings = $data['settings'] ?? null;
    $headRowClasses = $settings?->headRowClasses();
    $bodyRowClasses = $settings?->bodyRowClasses();

    $showTitle = !empty($title) && !$settings?->isHidden();
    $color = $settings?->sectionColor();
@endphp

<section @class(['universal-cards', $settings->sectionClasses(), 'pt-80 pt-40@xs pb-80 pb-40@xs bg-primary-k1' => $color === 'gray'])
         id="{{ hash('adler32', $data['id']) }}">
    <div class="container">
        @if($showTitle || !empty($description))
            <div @class([
                'row',
                'mb-40 mb-20@xs' => empty($headRowClasses),
                $headRowClasses => !empty($headRowClasses)
            ])>
                @if($showTitle)
                    <div @class(["col-12" => !$description , "col-4" => $description])>
                        <h3 class="section-headline universal-cards__heading">{!! $title !!}</h3>
                    </div>
                @endif
                @if(!empty($description))
                    <div class="col-8 col-3@xs">
                        <p class="text-body mt-20@xs">{!! $description !!}</p>
                    </div>
                @endif
                @if(!empty($translationData))
                    <div class="col-12 col-3@xs mt-40 mt-20@xs">
                        <div class="card-detail__right">
                            <div class="content-margin">
                                @foreach($translationData as $content)
                                    @include('various-content::chunks.editor.' . $content['type'], ['block' => $content])
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @endif

        <div @class([
             'row universal-cards__row',
             'rg-40 rg-15@xs' => empty($bodyRowClasses),
              $bodyRowClasses => !empty($bodyRowClasses),
            ])>
            @include('various-content::chunks.universal.list', [
               'data' => [
                   'items'=> $cards,
                   'body_col_classes'=> $settings?->bodyColClasses(),
                   'body_card_classes'=> $settings?->cardClasses(),
                   'body_card_padding_classes' => $settings?->cardPaddingClasses(),
                   'card_template'=> $settings?->cardTemplate(),
                   'button_margin'=> $settings?->getButtonClasses(),
               ]
           ])
        </div>
        @if(!empty($dictionary))
            <button class="button mt-15 w-100@xs d-none universal-cards__button-show-more">
                {!! $dictionary['show_more'] !!}
            </button>
        @endif
    </div>
</section>
