@php
    //todo: где используется? зачем нужно?
@endphp
<div class="card-feature">
    <div class="card-feature__content">
        <div class="card-feature__left">
            <x-picture class="card-feature__image" :attachments="$picture" />
        </div>

        <div class="card-feature__right">
            <div class="card-feature__right-top">
                <h3 class="primary-k10 mb-20 mb-15@xs">{!! $data['title']!!}</h3>
                <p class="text-subtitle primary-k10 border-bottom mb-20 pb-10">{!! $data['subtitle'] !!}</p>
                {!! $data['description'] !!}
            </div>
            <div class="card-feature__right-bottom">
                <a class="button button_text-button" href="{{ $data['buttonLink'] }}">{!! $data['buttonCaption'] !!}
                    <x-svg-use class="button__icon" slug="arrow-right"/>
                </a>
            </div>
        </div>
    </div>
</div>
