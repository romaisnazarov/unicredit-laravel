@php

if (empty($data['navigation'])) {
    return;
}

$navigation = $data['navigation']->getNavigation();
@endphp

<section class="breadcrumbs mt-30">
    <div class="container">
        <nav class="breadcrumbs__nav">
            @php
                /**
                 * @var \Tech\Various\Content\Services\NavigationChain\NodeChain $nav
                 * */
            @endphp
            @foreach($navigation as $nav)
                @if(!$loop->last)
                    <a href="{{$nav->getLink()}}">{!! strip_tags($nav->getTitle()) !!}</a>
                    <p>/</p>
                @else
                    <p>{!! strip_tags($nav->getTitle()) !!}</p>
                @endif
            @endforeach
        </nav>
        <p class="primary-t2 mt-20"></p>
    </div>
</section>
