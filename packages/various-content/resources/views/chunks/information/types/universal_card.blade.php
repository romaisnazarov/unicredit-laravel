@php
    /**
    * @var array $data
    * @var \Tech\Various\Content\Views\Settings\UniversalListSettings $settings
    * */
    $settings = $data['settings'];
@endphp

<div class="row rg-40 rg-15@xs universal-cards__row mt-40 mt-20@xs">
    @include('various-content::chunks.universal.list', [
                 'data' => [
                     'items'=> $data['cards'],
                     'body_col_classes'=> $settings->bodyColClasses() ?: 'col-6 col-3@xs',
                     'body_card_classes'=> $settings->cardClasses() ?: 'card-simple p-25 p-15@xs bg-primary-k1 minH-[350px]',
                     'card_template'=> $settings->cardTemplate(),
                     'button_margin'=> $settings->getButtonClasses(),
                 ]
             ])
</div>
