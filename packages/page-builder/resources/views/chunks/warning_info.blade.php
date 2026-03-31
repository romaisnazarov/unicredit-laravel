<div class="warning-info" data-cookie="{{ $id }}">
    <div class="warning-info__wrapper">
        <x-image class="warning-info__icon-info" :image-path="asset('assets/images/icons/tooltip-white.svg')"/>
        <div class="warning-info__text-wrapper">
            <p class="text-subtitle white">{{$title}}</p>
            @if($button)
                <a class="button button_white button_text-button" href="{{$button['link']}}">{{$button['name']}}
                    <x-svg-use class="button__icon" slug="arrow-right"/>
                </a>
            @endif

        </div>
    </div>
    <button class="warning-info__button-close">
        <x-svg-use class="warning-info__icon-close" slug="close"/>
    </button>
</div>
