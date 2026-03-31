@php
    /**
     * @var \Tech\Various\Content\Views\Dto\MenuAndPictureDto $dto

     */
@endphp

<section @class(["about", $dto->settings?->sectionClasses()]) id="{{ hash('adler32', $dto->id) }}">
    <div class="container">
        <div class="row flex-direction-column@xs">
            <div class="col-6 col-3@xs d-flex flex-direction-column">
                <h3 class="section-headline about__heading">{!! $dto->title !!}</h3>
                @if(!empty($dto->description))
                    <p class="text-body mt-20">{{html_entity_decode($dto->description)}}</p>
                @endif
                @if(!empty($dto->button_link) && !empty($dto->button_caption))
                    <a class="button button_text-button mt-20 mt-15@xs about__button" href="{{ $dto->button_link }}">
                        {{ $dto->button_caption }}
                        <x-svg-use class="button__icon" slug="arrow-right"/>
                    </a>
                @endif
                @if($dto->menu->isNotEmpty())
                    <div class="list-links mt-auto mt-20@xs about__list-links @if(array_key_exists('menu', $dto->settings?->classes)){{ implode(' ', $dto->settings?->classes['menu']) }}@endif">
                        @foreach($dto->menu as $menuItem)
                            <a class="list-links__item" href="{{ $menuItem->url }}" target="{{ $menuItem->target_blank }}">
                                <p class="text-subtitle list-links__text">{{ $menuItem->title }}</p>
                                <x-svg-use class="list-links__icon" slug="arrow-right"/>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
            <div class="col-6 col-3@xs">
                <x-picture
                    class="about__picture"
                    image-class="about__image"
                    :attachments="$dto->picture"
                />
            </div>
        </div>
    </div>
</section>
