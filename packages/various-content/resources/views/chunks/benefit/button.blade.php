@php
    /**
    * @var array $benefitTranslation
    */
@endphp

@if($benefitTranslation['link_as_button'])
    <a class="button w-100@xs mt-0@xs card-long__button d-block@xs text-align-left" href="{{ $benefitTranslation['link'] }}">
        {!! $benefitTranslation['link_caption'] !!}
    </a>
@else
    <a class="button button_text-button mt-40 mt-20@xs w-100@xs d-block@xs text-align-left" href="{{ $benefitTranslation['link'] }}">
        {{ $benefitTranslation['link_caption'] }}
        <x-svg-use class="button__icon" slug="arrow-right"/>
    </a>
@endif
