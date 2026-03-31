@php
    /**
     * @var \Tech\Various\Content\Views\Dto\ApprecriationDto $dto
     * */
@endphp

<section @class(["universal-cards", $dto->settings->sectionClasses()]) id="{{ hash('adler32', $dto->id) }}">
    <div class="container">
        @if(!$dto->settings->isHidden())
            <div class="col-4 col-3@xs">
                <h3 class="section-headline mb-15@xs universal-cards__heading">{!! $dto?->title !!}</h3>
            </div>
        @endif
        @if($dto->button_link)
            <div class="col-8 col-3@xs">
                <a class="button button_text-button ml-auto ml-0@xs" href="{{ $dto->link }}">
                    {{ $dto->button_caption }}
                    <x-svg-use class="button__icon" slug="arrow-right"/>
                </a>
            </div>
        @endif
        <div class="row rg-40 rg-15@xs universal-cards__row">
            @foreach($dto->items as $item)
                <div class="col-3 col-3@xs">
                    <div class="card-text">
                        <p class="section-headline mb-10">{!! $item['title'] !!}</p>
                        <p class="text-body">{{ $item['text'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
