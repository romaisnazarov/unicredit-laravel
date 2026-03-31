<div class="card-banner card-banner_between d-flex">
    <x-picture image-class="card-banner__image" :attachments="$benefitTranslation->picture()"/>
    <div class="card-banner__wrapper-main">
        <div class="card-banner__wrapper-text">
            <div>
                <p @class([
                    $benefitTranslation->title_class ?? "text-hero white",
                    "mt-auto" => !$withButton
                ])>{!! $benefitTranslation->title !!}</p>
                @if($benefitTranslation->description)
                    <p class="text-body white mt-10">{{ $benefitTranslation->description }}</p>
                @endif
            </div>
            @if($withButton)
                <a class="button button_white card-banner__button w-100@xs" href="{{ $benefitTranslation['link'] }}">
                    {{ $benefitTranslation['link_caption'] }}
                </a>
            @endif
        </div>
    </div>
</div>
