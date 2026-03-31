@php
    /**
    * @var array{title: non-empty-string, description: string, dictionary: array<non-empty-string, non-empty-string>} $data
     */
@endphp
<section class="not-found mt-80 mt-60@xs">
    <div class="container">
        <div class="col-12">
            <div class="not-found__card-not-found">
                <div class="not-found__wrapper-content">
                    <h3 class="section-headline not-found__card-heading">{!! $data['title'] !!}</h3>
                    <a href="{{ route('pages.home', ['locale' => request()->getLocale()]) }}" class="button button_text-button mt-30">
                        {{ $data['dictionary']['to-home'] }}
                        <x-svg-use class="button__icon" slug="arrow-right"/>
                    </a>
                </div>
                <img class="not-found__card-svg" src="{{ asset('/assets/images/services/man-not-found.webp') }}" alt=""/>
            </div>
        </div>
    </div>
</section>
