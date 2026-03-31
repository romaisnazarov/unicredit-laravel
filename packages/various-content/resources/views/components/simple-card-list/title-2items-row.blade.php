@php
    /**
    * @var \Tech\Various\Content\Views\Dto\ApprecriationDto $dto
    * */
@endphp

<section @class(["universal-cards", $dto->settings?->sectionClasses()]) id="{{ hash('adler32', $dto->id) }}">
    <div class="container">
        @if(!$dto->settings->isHidden())
            <div class="row mb-40 mb-20@xs">
                <div class="col-12">
                    <h3 class="universal-cards__heading">{!! $dto?->title !!} </h3>
                </div>
            </div>
        @endif
        <div class="row rg-15 universal-cards__row">
            @foreach($dto->items as $item)
                <div class="col-6 col-3@xs">
                    <div class="card-simple p-25 p-15@xs bg-primary-k1">
                        <p class="text-title mb-15">{!! $item['title'] !!}</p>
                        <p class="text-body">{!! $item['text'] !!}</p>
                        @isset($item['sub_text'])
                            <h3 class="text-title primary-t2 mt-auto">{!! $item['sub_text'] !!}</h3>
                        @endisset
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
