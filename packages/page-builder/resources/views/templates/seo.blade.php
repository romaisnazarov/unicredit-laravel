@php
    /**
    * @var $page
    */
    $seoSetting = $page['seo_setting'];
    $metaData = $seoSetting['meta_data'];
    $og_data = $seoSetting['og_data'];
    $pageUrl = null;
    $pageLang = null;
    $index = 'index';
    $follow = 'follow';
@endphp
@foreach($metaData as $key => $value)
    @if(!empty($value))
        @switch($key)
            @case('meta_title')
                <meta name="title" content="{{$value}}">
                @break
            @case('meta_keywords')
                <meta name="keywords" content="{{$value}}">
                @break
            @case('meta_description')
                <meta name="description" content="{{$value}}">
                @break
        @endswitch
    @endif
@endforeach
@switch($seoSetting)
    @case($seoSetting['noindex'])
        @php
            $index = $seoSetting['noindex'] ? 'noindex' : 'index';
        @endphp
    @case($seoSetting['nofollow'])
        @php
            $follow = $seoSetting['nofollow'] ? 'nofollow' : 'follow';
        @endphp
@endswitch
@foreach($og_data as $key => $value)
    @switch($key)
        @case('og:title')
            <meta property="og:title" content="{{$value}}">
            @break
        @case('og:description')
            <meta property="og:description" content="{{$value}}">
            @break
        @case('og:image')
            <meta property="og:image" content="{{$value}}">
            @break
        @case('og:url')
            <meta property="og:url" content="{{config('app.url') . $value}}">
            @break
        @case('og:type')
            <meta property="og:type" content="{{$value}}">
            @break
        @case('og:site_name')
            <meta property="og:site_name" content="{{$value}}">
            @break
        @case('og:locale')
            <meta property="og:locale" content="{{$value}}">
            @break
    @endswitch
@endforeach
<meta name="robots" content="{{$index}}, {{$follow}}">
@if(!empty($links = $page['seo_canonical_alternate']))
    <link rel="canonical" href="{{ $links['canonical'] }}"/>
    @foreach($links['alternates'] as $alternate)
        <link rel="alternate" href="{{ $alternate['page_url'] }}" hreflang="{{ $alternate['page_lang'] }}"/>
    @endforeach
@endif
