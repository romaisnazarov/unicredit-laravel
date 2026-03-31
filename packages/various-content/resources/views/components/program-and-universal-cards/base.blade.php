@php
    /**
    * @var array $data
    * @var \Tech\Various\Content\Models\Programs\Program $program
    * @var \Tech\Various\Content\Views\Settings\LongCardAndUniversalCardsSettings $settings
     */
    $program = $data['program'];
    $settings = $data['settings'];
    $headRowClasses = $settings->headRowClasses();
@endphp
<section @class(["universal-cards", $settings->sectionClasses()]) id="{{ hash('adler32', $data['id']) }}">
    <div class="container">
        <div @class([
            'row',
            'rg-40 rg-15@xs universal-cards__row' => $program !== null
            ])>
            <div class="col-12 col-3@xs">
                <div class="card-feature d-flex@xs flex-direction-column@xs p-0 bg-transparent">
                    <div class="card-feature__content d-contents@xs">
                        <div class="card-feature__left order-2@xs mt-20@xs mb-5@xs">
                            <x-picture class="card-feature__picture" image-class="card-feature__image" :attachments="$program->translation_or_default->picture()"/>
                        </div>
                        <div class="card-feature__right card-feature__right_flex order-1@xs">
                            @include('various-content::chunks.programs.content.base', [
                                'data' => [
                                'title' => $program->tod->title,
                                'description' => $program->tod->short_description,
                                'buttons' => $program->tod->buttons,
                                'position_name' => 'right',
                                'content' => $program->contents_tod,
                              ]
                            ])
                        </div>
                    </div>
                </div>
            </div>
            @include('various-content::chunks.universal.list', [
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
