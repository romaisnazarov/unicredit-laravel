@php
    use Tech\Page\Builder\Model\PageBuilders\PageBuilder;
    use Tech\Page\Builder\Services\Builder\ViewContract;

    $lang = str_replace('_', '-', app()->getLocale());
@endphp

<!DOCTYPE html>
<html lang="{{ $lang }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{$page['seo_setting']['page_title'] ?? $page['translation_or_default']['title']}}</title>

{{--    <meta name="description" content="{{$page['translation_or_default']['meta_description']}}"/>--}}
    <meta name="format-detection" content="telephone=no"/>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}"/>
    <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon/favicon-96x96.png') }}" sizes="96x96">
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/images/favicon/favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/favicon/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @if(!empty($page['seo_setting']))
        @include('page-builder::templates.seo')
    @endif
</head>
<body>
<h1 class="sr-only">{{$page['seo_setting']['page_title'] ?? $page['translation_or_default']['title']}}</h1>
@php
    /**
     * @var PageBuilder $page
     * @var \Illuminate\Support\Collection<ViewContract> $views
     */
@endphp
@foreach($views as $view)

    <x-editable-section :buttons="$view->editableButtons()">
        @include($view->template, [
          'page' => $page,
          'data' => $view->getData(),
          'dto' => $view->getDto()
      ])
    </x-editable-section>

@endforeach
<x-page-edit-link :pageId="$page['id']"></x-page-edit-link>
<x-svg-sprite :only-used="true"/>

@stack('scripts')
@include('page-builder::templates.scripts', ['scripts' => $scripts, 'cspNonce' => $cspNonce ?? null])
<script src="{{ asset('js/main.js') }}" defer nonce="{{ $cspNonce ?? '' }}"></script>

@stack('styles')
@if($page['cookie_data']['show_cookie'] === true)
    @include('page-builder::templates.cookie')
@endif
</body>
</html>
