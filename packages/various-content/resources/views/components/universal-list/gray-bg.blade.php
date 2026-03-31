@php
    /**
     * @var array $data
     * */
    $title = $data['title'];
    $description = $data['description'];
    $cards = $data['cards'];

    /** @var \Tech\Various\Content\Views\Settings\UniversalListSettings|null $settings */
    if(empty($data['settings'])){
        $settings = null;
    } else {
        $settings = $data['settings'];
    }
    $headRowClasses = $settings?->headRowClasses();
    $bodyRowClasses = $settings?->bodyRowClasses();
    $showTitle = !empty($title) && !$settings?->isHidden();
@endphp
<section @class([
        'universal-cards pt-80 pt-40@xs pb-80 pb-40@xs bg-primary-k1',
        $settings->sectionClasses()
    ]) id="{{ hash('adler32', $data['id']) }}">
    <div class="container">
        @if($showTitle || !empty($description))
            <div @class([
                'row',
                'mb-40 mb-20@xs' => empty($headRowClasses),
                $headRowClasses => !empty($headRowClasses)
            ])>
                @if($showTitle)
                    <div @class(["col-12" => !$description , "col-4 col-3@xs" => $description ])>
                        <h3 class="section-headline universal-cards__heading mb-15@xs">{!! $title !!}</h3>
                    </div>
                @endif
                @if(!empty($description))
                    <div class="col-8 col-3@xs">
                        <p class="text-body">{!! $description !!}</p>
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
                   'card_template'=> $settings?->cardTemplate(),
                   'button_margin'=> $settings?->getButtonClasses(),
                   'parent_template_gray' => true
               ]
           ])
        </div>
    </div>
</section>
