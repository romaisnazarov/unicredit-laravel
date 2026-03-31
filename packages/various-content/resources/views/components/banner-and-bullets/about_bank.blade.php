@php
    //todo: костыль и вообще не используетя
@endphp

<section class="universal-cards mt-80 mt-60@xs">
    <div class="container">
        <div class="row mb-40 mb-25@xs">
            <div class="col-12">
                <h3 class="universal-cards__heading">{{$dto->title}}</h3>
            </div>
        </div>

        <div class="row rg-25@xs flex-direction-column-reverse@xs universal-cards__row">
            <div class="col-6 col-3@xs">
                <div class="card-banner card-banner_border-image-none d-flex">
                    <x-picture image-class="card-banner__image" :attachments="$dto->mainBanner->translation_or_default->picture()"></x-picture>
                    <p class="text-hero white mt-auto"> {{$dto->mainBanner->translation_or_default?->title }}</p>
                </div>
            </div>
            <div class="col-6 col-3@xs">
                <div class="card-grid">
                    @foreach($dto->items as $item)
                        <div class="card-grid__grid-item">
                            <div class="card-simple card-simple_h-250 p-25 p-15@xs bg-primary-k1 border-radius-4">
                                <x-svg-use class="card-simple__svg" slug="{{$item['icon']}}"/>
                                <p class="text-body mt-20">{{$item['text']}}</p>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>
    </div>
</section>
