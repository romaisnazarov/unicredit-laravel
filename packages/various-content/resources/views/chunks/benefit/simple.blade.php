<div class="card-banner card-banner_border-image-none d-flex flex-direction-column">
    <x-picture image-class="card-banner__image" :attachments="$benefitTranslation->picture()"/>
    @if($withTitle)
        <p @class([
            $benefitTranslation->title_class ?? "text-hero white mt-auto"
        ])>{!! $benefitTranslation->title !!}</p>
    @endif
    @if($withButton)
        <a class="button button_white button_text-button mt-10" href="{{$benefitTranslation->link}}" target="_self">
            {{$benefitTranslation->link_caption}}
            <svg xmlns="http://www.w3.org/2000/svg" class="button__icon"><use href="#arrow-right" xlink:href="#arrow-right" x="0" y="0"></use></svg>
        </a>
    @endif
</div>
