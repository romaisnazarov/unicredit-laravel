@php
    /**
     * @var array $data
     * */

    $title = $data['title'];
    $description = $data['description'];
    $translationData = $data['content'] ?? [];
    $cards = $data['cards'];
    /** @var \Tech\Various\Content\Views\Settings\UniversalListSettings $settings */
    $settings = $data['settings'];
    $headRowClasses = $settings->headRowClasses();
    $bodyRowClasses = $settings->bodyRowClasses();
    $showTitle = !empty($title) && !$settings->isHidden();
@endphp

<section @class(['details',  $settings->sectionClasses()]) id="{{ hash('adler32', $data['id']) }}">
    <div class="container">
        <div class="card-detail-cards__left">
            <div @class([
                'row',
                'rg-40 rg-20@sm rg-15@xs' => empty($headRowClasses),
                $headRowClasses => !empty($headRowClasses)
            ])>
                <div class="col-4 col-3@xs">
                    @if($showTitle)
                        <div class="card-detail__left">
                            <h3 class="section-headline">{!! $title !!}</h3>
                        </div>
                    @endif
                </div>
                <div class="col-8 col-3@xs">
                    <div class="row rg-40 rg-15@xs">
                        <div class="col-12">
                            @if(!empty($translationData))
                                @foreach($translationData as $content)
                                    @include('various-content::chunks.editor.' . $content['type'], ['block' => $content])
                                @endforeach
                            @endif
                        </div>
                        @include('various-content::chunks.universal.list', [
                             'data' => [
                                 'items'=> $cards,
                                 'body_col_classes'=> $settings->bodyColClasses(),
                                 'body_card_classes'=> $settings->cardClasses(),
                                 'card_template'=> $settings->cardTemplate(),
                                 'button_margin'=> $settings->getButtonClasses(),
                                 'show_title' => $showTitle
                             ],
                         ])
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
