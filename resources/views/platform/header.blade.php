@php use Tech\MainKernel\Enums\Language; @endphp

@push('head')
    <meta name="robots" content="noindex"/>
    <meta name="google" content="notranslate">
    <link
        href="{{ asset('/vendor/orchid/favicon.svg') }}"
        sizes="any"
        type="image/svg+xml"
        id="favicon"
        rel="icon"
    >

    <!-- For Safari on iOS -->
    <meta name="theme-color" content="#21252a">
@endpush

<div class="h2 d-flex align-items-center">
    @auth
        <x-orchid-icon path="bs.house" class="d-inline d-xl-none"/>
        <div class="row">
            <div class="col-12">
                <a class="header-brand order-last link-body-emphasis" href="{{ route(config('platform.index')) }}">
                    <p class="my-0 {{ auth()->check() ? 'd-none d-xl-block' : '' }}">
                        {{ config('app.name') }} ({{config('app.dc_name')}})
                    </p>
                </a>
            </div>
            <div class="col-12 mt-4" data-controller="language"
                 data-language-route="<?=route('platform.localization.change')?>">
                <label>
                    <select data-turbo="false" class="form-select" data-language-target="select"
                            data-action="change->language#select">
                        @foreach(Language::cases() as $enum)
                            <option
                                value="<?=$enum->value?>" <?= $enum->value == App::getLocale() ? 'selected' : ''; ?>><?= $enum->name(); ?></option>
                        @endforeach
                    </select>
                </label>
            </div>
        </div>
    @endauth

</div>
