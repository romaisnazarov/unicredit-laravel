@php
    $tabCount = null;//todo: пока не используем. Разобраться как должны работать табы. Логика реализована на фронте.
    if($tabCount) {
        $hiddenTabs = $info->slice($tabCount);
    }
    $hideTitle = $hideTitle ?? false;
@endphp

<div class="container">
    @if (!$hideTitle)
        <h2 class="h3 primary-k10 mb-40 mb-20@xs"> {!! $title !!}</h2>
    @endif
    <div @class([
            "tabs__buttons tabs__buttons_fix-width mb-40 mb-20@xs",
            "tabs__buttons_vertical-mobile" => $isVerticalMobile ?? false
        ]) data-button-more="{{ $tabMoreCaption }}">
        @if($tabCount)
            @foreach($info as $tab)
                @if($loop->iteration <= $tabCount)
                    <button @class([
                            'tabs__button',
                            'js-tabs-button-active' => $loop->first
                        ]) type="button" data-tab="{{ hash('adler32', $tab->getKey()) }}">
                        <span>{{ $tab->title }}</span>
                    </button>
                @endif
            @endforeach

            @if(isset($hiddenTabs) && $hiddenTabs->isNotEmpty())
                    <div class="tabs__dropdown">
                        <div class="tabs__dropdown-head">
                            {{ $tabMoreCaption }}
                            <x-svg-use class="tabs__dropdown-icon" slug="arrow-dropdown"/>
                        </div>
                        <div class="tabs__dropdown-list">
                            @foreach($hiddenTabs as $tab)
                                <button class="tabs__button" type="button" data-tab="{{ hash('adler32', $tab->getKey()) }}">
                                    <span>{{ $tab->title }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
            @endif
        @else
            @foreach($info as $tab)
                <button @class([
                            'tabs__button',
                            'js-tabs-button-active' => $loop->first
                        ]) type="button" data-tab="{{ hash('adler32', $tab->getKey()) }}">
                    <span>{!! html_entity_decode($tab->title) !!}</span>
                    @if($subtitle = $tab->getAttribute('tab')->getAttribute('tod')->getAttribute('subtitle'))
                        <span class="mt-5">{{$subtitle}}</span>
                    @endif
                </button>
            @endforeach
        @endif
    </div>
    @foreach($info as $tab)
        <div data-tab-content="{{ hash('adler32', $tab->getKey()) }}">
            @if(isset($tab->getAttribute('tab')->template))
                @include( Tech\Various\Content\Enums\Information\InformationTabTemplate::tryFrom($tab->getAttribute('tab')->template)?->template(), compact('tab'))
            @else
                @include('various-content::chunks.information.tabs.base', compact('tab'))
            @endif
        </div>
    @endforeach
</div>
