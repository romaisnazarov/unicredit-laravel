@php

    /**
 * @var $data array
     * @var \Illuminate\Database\Eloquent\Collection $items
     * @var \Tech\Page\Builder\Model\PageBuilders\SectionSettings $settings
     * */
        $items = $data['items'];
        $dictionary = $data['dictionary'];
        $settings = $data['settings']
@endphp
<section @class(["universal-cards", $settings->sectionClasses()])>
    <div class="container">
        <div class="row mb-40 mb-20@xs">
            <div class="col-12">
                <h3 class="section-headline universal-cards__heading">{{$data['title']}}</h3>
            </div>
        </div>
        <div class="row rg-70 rg-40@xs universal-cards__row">
            @php
                /**
                * @var $item \Tech\Various\Content\Models\Coins\Coin
                 * */
            @endphp
            @foreach($items as $item)
                <div class="col-4 col-3@xs">
                    <div class="card-news" data-modal-form="invoice-form" data-modal-id="{{$item->getKey()}}">
                        <x-picture class="card-news__picture" image-class="card-news__image" :attachments="$item->tod->picture()"/>
                        <p class="text-title no-uppercase mt-20 mb-25 card-news__title">{{$item->tod->title}}</p>
                        <button class="button button_text-button card-news__button">
                            {{$dictionary->get('more_details')}}
                            <x-svg-use class="button__icon" slug="arrow-right"/>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @include('various-content::components.coins.modal')
</section>
