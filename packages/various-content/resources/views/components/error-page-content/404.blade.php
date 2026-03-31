@php
    /**
    * @var array{title: non-empty-string, description: string, dictionary: array<non-empty-string, non-empty-string>} $data
     */
@endphp
<section class="not-found mt-80 mt-60@xs">
    <div class="container">
        <div class="col-6 col-8@lg col-3@xs mx-auto">
            <div class="card-simple align-items-center not-found__card-simple">
                <x-svg-use class="card-simple__svg" slug="chatbot-sad"/>
                <h3 class="section-headline my-25">{!! $data['title'] !!}</h3>
                <p class="text-body">{!! $data['description'] !!}</p>
                <a href="{{ route('pages.home', ['locale' => request()->getLocale()]) }}" class="button mt-30 w-100@xs">
                    {{ $data['dictionary']['to-home'] }}
                </a>
            </div>
        </div>
    </div>
</section>
