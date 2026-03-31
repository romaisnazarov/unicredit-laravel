@php
    /**
     * @var array $data
     * */

    $title = $data['title'];
    $description = $data['description'];
    $cards = $data['cards'];
    /** @var \Tech\Various\Content\Views\Settings\UniversalListSettings $settings */
    $settings = $data['settings'];
    $headRowClasses = $settings->headRowClasses();
    $bodyRowClasses = $settings->bodyRowClasses();
    $showTitle = !empty($title) && !$settings->isHidden();
@endphp

<section @class(['details',  $settings->sectionClasses()]) id="{{ hash('adler32', $data['id']) }}">
    <div class="container">
        <div class="card-detail-cards">
            @if($showTitle)
                <div class="col-4 col-3@xs">
                    <div class="card-detail__left">
                        <h3 class="section-headline mb-20@xs">{!! $title !!}</h3>
                    </div>
                </div>
            @endif

            <div class="col-8 col-3@xs">
                <div @class([
                'row',
                'rg-40 rg-20@sm rg-15@xs' => empty($headRowClasses),
                $headRowClasses => !empty($headRowClasses)
            ])>
                    @include('various-content::chunks.universal.list', [
                       'data' => [
                           'items'=> $cards,
                           'body_col_classes'=> $settings->bodyColClasses(),
                           'body_card_classes'=> $settings->cardClasses(),
                           'card_template'=> $settings->cardTemplate(),
                           'button_margin'=> $settings->getButtonClasses(),
                           'show_title' => $showTitle,
                           'card_title_position_bottom' => $settings->cardTitlePosition()
                       ],
                   ])
                </div>
            </div>
        </div>
    </div>
</section>
