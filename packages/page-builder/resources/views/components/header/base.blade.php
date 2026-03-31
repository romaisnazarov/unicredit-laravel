@php
    /**
     * @var array $data
     * */

    $sLoginPersonalAccountLink = $data['settings']['login_personal_account_link'] ?? null;

    $topPageUrl = $data['current_section_top_page_url'] ?? $data['language']['home_url'] ?? '/';
    $logoHref = '/' . ltrim($topPageUrl, '/');

    $searchLink = Route::has('search.results') ? route('search.results') : '';
    $isAtmOfficesUrl = request()->is('ofisy-i-bankomaty*'); //todo: костыль
    $isSearchPageUrl = request()->is('poisk*'); //todo: костыль
@endphp

<header class="header">
    @if(!empty($data['warning']))
        @include('page-builder::chunks.warning_info', [
            'id' => $data['warning']['id'],
            'title' => $data['warning']['translation_or_default']['text'],
            'button' => !empty($data['warning']['translation_or_default']['button'])
                ? reset($data['warning']['translation_or_default']['button'])
                : null,
        ])
    @endif
    <div class="container container_medium">
        <div class="header__top">
            <a class="logo header__logo" href="{{ $logoHref }}" aria-label="Логотип сайта" tabindex="0"
               title="Логотип">
                <x-image :image-path="asset('/assets/images/logo/logo-ru-black.svg')"/>
            </a>
            @if($data['menu_tree_top'])
                <div class="header__top-links">
                    @foreach($data['menu_tree_top'] as $item)
                        <a @class([
                                    "button-toggle button-toggle_vertical header__top-link",
                                    "button-toggle_active" => $item['is_active'] ?? false
                                ]) href="<?=$item['url']?>">
                            @if(!empty($item['icon']))
                                <x-svg-use class="button-toggle__icon" slug="{{ $item['icon'] }}"/>
                            @endif
                            <span class="button-toggle__text"><?= $item['translation_or_default']['title'] ?></span>
                        </a>
                    @endforeach
                    <button @class([
                            "button-toggle button-toggle_vertical header__top-link js-search-button",
                            "button-toggle_active" => $isSearchPageUrl
                        ])>
                        <x-svg-use class="button-toggle__icon" slug="search"/>
                        <span class="button-toggle__text d-none@xs">{{ $data['dictionary']['search'] ?? 'search' }}</span>
                    </button>
                </div>
            @endif

            @if($sLoginPersonalAccountLink)
                <button class="button-toggle button-toggle_vertical header__top-link button-toggle_autorization">
                    <x-svg-use class="button-toggle__icon" slug="door"/>
                    <span class="button-toggle__text d-none@xs">{{ $data['dictionary']['enter'] ?? 'enter' }}</span>
                </button>
                <div class="header__modal-autorization">
                    <a class="text-with-icon header__text-with-icon" target="_blank" href="https://enter.unicredit.ru">
                        <x-svg-use class="text-with-icon__icon" slug="svg-autorization-individuals"/>
                        <div class="text-with-icon__wrapper">
                            <p class="text-title mb-5">{{ $data['dictionary']['auth_enter'] ?? 'auth_enter' }}</p>
                            <p class="text-body">{{ $data['dictionary']['auth_enter_title'] ?? 'auth_enter_title' }}</p>
                        </div>
                    </a>
                    <a class="text-with-icon header__text-with-icon" target="_blank" href="https://gws.unicredit.ru">
                        <x-svg-use class="text-with-icon__icon" slug="svg-autorization-bisiness"/>
                        <div class="text-with-icon__wrapper">
                            <p class="text-title mb-5">{{ $data['dictionary']['auth_business'] ?? 'auth_business' }}</p>
                            <p class="text-body">{{ $data['dictionary']['auth_business_title'] ?? 'auth_business_title' }}</p>
                        </div>
                    </a>
                    <a class="text-with-icon header__text-with-icon" target="_blank" href="https://app.unicredit.ru">
                        <x-svg-use class="text-with-icon__icon" slug="svg-autorization-mobile"/>
                        <div class="text-with-icon__wrapper">
                            <p class="text-title mb-5">{{ $data['dictionary']['auth_mobile'] ?? 'auth_mobile' }}</p>
                            <p class="text-body">{{ $data['dictionary']['auth_mobile_title'] ?? 'auth_mobile_title' }}</p>
                        </div>
                    </a>
                </div>
            @endif
        </div>
        @if(!$isAtmOfficesUrl)
            <div class="header__bottom">
                <div class="dropdown header__dropdown">
                    @if($isCurrent = array_filter($data['site_sections'], static fn($s) => $s['is_current']))
                        <div class="dropdown__head">
                            <div class="dropdown__text">{{reset($isCurrent)['translation_or_default']['title']}}</div>
                            @if(count($data['site_sections']) > 1)
                                <x-svg-use class="dropdown__icon" slug="arrow-dropdown"/>
                            @endif
                        </div>
                    @endif

                    @if(count($data['site_sections']) > 1)
                        <div class="dropdown__list">
                            @foreach($data['site_sections'] as $section)
                                <a class="dropdown__item"
                                   href="{{ $section['url']}}">{{ $section['translation_or_default']['title'] }}</a>
                            @endforeach
                        </div>
                    @endif
                </div>
                <div class="menu">
                    @if($data['site_sections'])
                        <div class="menu__top">
                            <div class="menu__top-links">
                                @foreach($data['site_sections'] as $section)
                                    <a class="menu__top-link" href="{{$section['url']}}">
                                        {{ $section['translation_or_default']['title'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    <div class="menu__middle">
                        @if($data['menu_tree_bottom'])
                            <nav class="navigation">
                                @php
                                    $needCloseExtraNavigation = false;
                                    $startIndexExtraLinks = 3;
                                @endphp
                                @foreach($data['menu_tree_bottom'] as $keyFirst => $first)
                                    @if($keyFirst == $startIndexExtraLinks)
                                        @php
                                            $needCloseExtraNavigation = true;
                                        @endphp
                                        <div class="navigation__item">
                                            <button class="button-toggle button-toggle_arrow-down navigation__link js-extra-button">
                                        <span class="button-toggle__text navigation__link-text">
                                            {{$data['dictionary']['more'] ?? 'more'}}
                                        </span>
                                                <x-svg-use class="button-toggle__arrow" slug="arrow-dropdown" x="0" y="0"/>
                                            </button>
                                        </div>
                                        <div class="navigation__extra-links js-extra">
                                    @endif
                                            <div class="navigation__item">
                                                @php
                                                    $openInNewTab = ($first['target_blank'] ?? false) ? '_blank' : '_self';
                                                @endphp
                                                @if($first['url'] && !count($first['children']))
                                                    <a @class([
                                                        "button-toggle button-toggle_arrow-right navigation__link",
                                                        "button-toggle_active" => $first['is_current'] ?? false
                                                    ]) href="{{ $first['url'] }}" target="{{ $openInNewTab }}">
                                                    <span
                                                        class="button-toggle__text navigation__link-text">{{ $first['translation_or_default']['title'] }}</span>
                                                    </a>
                                                @else
                                                    <button @class([
                                                        "button-toggle button-toggle_arrow-right navigation__link",
                                                        "button-toggle_active" => $first['is_current'] ?? false
                                                ])>
                                                    <span
                                                        class="button-toggle__text navigation__link-text">{{$first['translation_or_default']['title'] }}</span>
                                                        <x-svg-use class="button-toggle__arrow navigation__link-icon"
                                                                   slug="arrow-right"/>
                                                    </button>
                                                @endif
                                                @if(!empty($first['children']))
                                                    <div class="navigation__content"
                                                         data-columns="{{ $first['cnt_columns'] ?: 4 }}">
                                                        <div class="navigation__content-wrap">
                                                            <button class="navigation__button-back" type="button">
                                                                <x-svg-use class="navigation__button-back-icon"
                                                                           slug="arrow-right"/>
                                                                Назад
                                                            </button>
                                                            @php
                                                                $groupedChildren = collect($first['children'])
                                                                    ->groupBy('in_column')
                                                                    ->sortKeys();
                                                            @endphp
                                                            @foreach($groupedChildren as $sort => $group)
                                                                <div class="navigation__group">
                                                                    @foreach($group as $second)
                                                                        @include('page-builder::chunks.header-menu-link', [
                                                                            'item' => $second,
                                                                            'hasChildren' => !empty($first['children']),
                                                                        ])
                                                                        @if(!empty($second['children']))
                                                                            <ul class="navigation__group-list">
                                                                                @foreach($second['children'] as $third)
                                                                                    <li class="navigation__group-item">
                                                                                        @include('page-builder::chunks.header-menu-link', ['item' => $third])
                                                                                    </li>
                                                                                @endforeach
                                                                            </ul>
                                                                        @endif
                                                                    @endforeach
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                            @if($needCloseExtraNavigation && count($data['menu_tree_bottom']) - 1 === $keyFirst)
                                        </div>
                                    @endif
                                @endforeach
                            </nav>
                        @endif
                    </div>

                    <div class="menu__bottom">
                        @if($data['menu_tree_mobile_bottom'])
                            <div class="menu__bottom-links">
                                @foreach($data['menu_tree_mobile_bottom'] as $item)
                                    @php
                                        $openInNewTab = ($item['target_blank'] ?? false) ? '_blank' : '_self';
                                    @endphp
                                    <a class="button-toggle button-toggle_vertical button-toggle_dark"
                                       href="<?=$item['url']?>"
                                       target="{{ $openInNewTab }}"
                                    >
                                        <x-svg-use class="button-toggle__icon" slug="{{$item['icon']}}"/>
                                        <span class="button-toggle__text"><?= $item['translation_or_default']['title'] ?></span>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                        {{--            todo: скрыто до полной реализации английской версии--}}
                        <div class="dropdown dropdown_dark menu__dropdown mb-20">

{{--                            <div class="dropdown__head">--}}
{{--                                <div class="dropdown__text">{{$data['language']['name']}}</div>--}}
{{--                                @if(count($data['languages']) > 1)--}}
{{--                                    <x-svg-use class="dropdown__icon" slug="arrow-dropdown"/>--}}
{{--                                @endif--}}
{{--                            </div>--}}
{{--                            @if(count($data['languages']) > 1)--}}
{{--                                <div class="dropdown__list">--}}
{{--                                    @foreach($data['languages'] as $language)--}}
{{--                                        <a class="dropdown__item" href="{{$language['url']}}">{{$language['name']}}</a>--}}
{{--                                    @endforeach--}}
{{--                                </div>--}}
{{--                            @endif--}}
                        </div>
                    </div>
                </div>
                {{--            todo: скрыто до полной реализации английской версии--}}
                {{--            <div class="dropdown header__dropdown">--}}
                {{--                <div class="dropdown__head">--}}
                {{--                    <div class="dropdown__text">{{$data['language']['name']}}</div>--}}
                {{--                    @if(count($data['languages']) > 1)--}}
                {{--                        <x-svg-use class="dropdown__icon" slug="arrow-dropdown"/>--}}
                {{--                    @endif--}}
                {{--                </div>--}}
                {{--                @if(count($data['languages']) > 1)--}}
                {{--                    <div class="dropdown__list">--}}
                {{--                        @foreach($data['languages'] as $language)--}}
                {{--                            <a class="dropdown__item" href="{{$language['url']}}">{{$language['name']}}</a>--}}
                {{--                        @endforeach--}}
                {{--                    </div>--}}
                {{--                @endif--}}
                {{--            </div>--}}
            </div>
        @endif
        @if($data['is_footer_mobile_menu'])
            <button class="header__burger" type="button">
                <x-svg-use class="header__burger-icon" slug="closed"/>
                <x-svg-use class="header__burger-icon" slug="opened"/>
            </button>
        @endif
        <div class="header__search">
            <div class="header__search-bg"></div>
            <div class="header__search-wrap">
                <button class="header__search-close" type="button">
                    <x-svg-use class="header__search-close-icon" slug="opened"/>
                </button>
                <div class="header__search-content">
                    <div class="header__search-input">
                        <input class="header__search-input-field" placeholder="{{$data['dictionary']['site_search'] ?? 'Site search'}}" type="text" />
                        <span class="header__search-input-button">
                            <x-svg-use class="header__search-input-button-icon" slug="search"/>
                        </span>
                    </div>
                    <div class="header__search-results"></div><a class="header__search-button" href="{{$searchLink}}">
                        <p class="text-label white">{{$data['dictionary']['search'] ?? 'search'}}</p>
                        <x-svg-use class="header__search-button-icon" slug="arrow-right"/>
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>
