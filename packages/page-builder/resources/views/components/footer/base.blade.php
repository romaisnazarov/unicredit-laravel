@php
    /**
      * @var array $data
      * */

    $sOnlineChatWorkingHours = $data['settings']['online_chat_working_hours'] ?? null;
    $sAppStoreLink = $data['settings']['mobile_app_appstore_link'] ?? null;
    $sPlayMarketLink = $data['settings']['mobile_app_play_market_link'] ?? null;
    $sAppHuaweiLink = $data['settings']['mobile_app_huawei_link'] ?? null;
    $sPhoneNumberByRussia = $data['settings']['phone_number_by_russia'] ?? null;
    $sPhoneNumber = $data['settings']['phone_number'] ?? null;
    $sVkSocialLink = $data['settings']['vk_social_link'] ?? null;
    $sYoutubeLink = $data['settings']['youtube_link'] ?? null;
    $sXSocialLink = $data['settings']['x_social_link'] ?? null;

    /** @var \Tech\Page\Builder\Model\PageBuilders\SectionSettings $sectionSettings */
    $sectionSettings = $data['section_settings'];

    $topPageUrl = $data['current_section_top_page_url'] ?? $data['language']['home_url'] ?? '/';
    $logoHref = '/' . ltrim($topPageUrl, '/');
@endphp

</main>
<footer @class(['footer', $sectionSettings->sectionClasses(false)])>
    <div class="container footer__container">
        <div class="footer__block-top">
            <div class="footer__left-part">
                <div class="footer__wrapper-links">
                    @foreach(['menu_left', 'menu_middle', 'menu_right'] as $menuType)
                        @php
                            if (!isset($data[$menuType])) {
                                continue;
                            }

                            $menuTree = $data[$menuType];
                        @endphp
                        <div class="footer__column g-0">
                            @foreach($menuTree as $first)
                                @php
                                    $openInNewTab = ($first['target_blank'] ?? false) ? '_blank' : '_self';
                                @endphp
                                <div @class([
                                    "accordion accordion_only-mobile footer__accordion",
                                    'mb-40 mb-0@xs' => !empty($first['children']),
                                    'mb-20 mb-0@xs' => empty($first['children']),
                                ])>
                                    <div class="accordion__title-wrap">
                                        @if($first['is_link'])
                                            <a class="accordion__title footer__accordion-title"
                                               href="{{ $first['url'] }}"
                                               target="{{ $openInNewTab }}"
                                            >
                                                {!! html_entity_decode($first['translation_or_default']['title']) !!}
                                            </a>
                                        @else
                                            <p class="accordion__title footer__accordion-title">{{$first['translation_or_default']['title']}}</p>
                                        @endif
                                        <x-svg-use class="accordion__svg-icon" slug="arrow-triangle"/>
                                    </div>
                                    @if(!empty($first['children']))
                                        <div class="accordion__body footer__accordion-body">
                                            <div class="accordion__content">
                                                <div class="footer__link-list">
                                                    @foreach($first['children'] as $second)
                                                        @php
                                                            $openInNewTab = ($second['target_blank'] ?? false) ? '_blank' : '_self';
                                                        @endphp
                                                        <a class="text-body footer__center-link"
                                                           href="{{ $second['url'] }}"
                                                           target="{{ $openInNewTab }}"
                                                        >
                                                            {!! html_entity_decode($second['translation_or_default']['title']) !!}
                                                        </a>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
                @if($data['menu_bottom'])
                    <span class="footer__wrapper-breadcrumbs">
                        @foreach($data['menu_bottom'] as $item)
                            @php
                                $openInNewTab = ($item['target_blank'] ?? false) ? '_blank' : '_self';
                            @endphp
                            <span class="footer__breadcrumbs-item">
                                <a class="footer__breadcrumbs-text text-disclaimer primary-k3"
                                   href="{{$item['url']}}"
                                   target="{{ $openInNewTab }}"
                                >
                                    {{$item['translation_or_default']['title']}}
                                </a>
                                @if(!$loop->last)
                                    <p class="footer__breadcrumbs-point">•</p>
                                @endif
                            </span>
                        @endforeach
                    </div>
                @endif
            <div class="footer__right-part">
                <div class="footer__wrapper-socials">
                    <div class="footer__applications">
                        <div class="footer__wrap-applications">
                            <p class="text-body fw700 white mb-5">{{$data['dictionary']['mobile_application'] ?? 'mobile_application'}}</p>
                            <p class="text-body primary-k3">{{$data['dictionary']['ios_android_huawei'] ?? 'ios_android_huawei'}}</p>
                        </div>
                        <x-svg-use slug="mobile-application"/>
                    </div>
                    <div class="footer__wrap-icons">
                        @if($sPlayMarketLink)
                            <a class="footer__icons" target="_blank" href="{{$sPlayMarketLink}}">
                                <x-svg-use slug="play-market"/>
                            </a>
                        @endif
                        @if($sAppHuaweiLink)
                            <a class="footer__icons" target="_blank" href="{{$sAppHuaweiLink}}">
                                <x-svg-use slug="huawey"/>
                            </a>
                        @endif
                        @if($sAppStoreLink)
                            <a class="footer__icons" target="_blank" href="{{$sAppStoreLink}}">
                                <x-svg-use slug="app-store"/>
                            </a>
                        @endif
                    </div>
                    @if($data['menu_information'])
                        @foreach($data['menu_information'] as $k => $item)
                            <a @class([
                                    'text-body', 'fw700', 'white',
                                    'mt-30 mt-20@md' => !$k,
                                    'mb-10' => $k != count($data['menu_information']) - 1,
                                    'mb-80 mb-125@md mb-20@xs' => $k == count($data['menu_information']) - 1
                                ]) class="text-body fw700 white mb-10"
                               href="{{$item['url']}}">{{$item['translation_or_default']['title']}}</a>
                        @endforeach
                    @endif

                    <div class="footer__wrap-icons">
                        @if($sXSocialLink)
                            <a class="footer__icons" target="_blank" href="{{$sXSocialLink}}">
                                <x-svg-use slug="x-social"/>
                            </a>
                        @endif
                        @if($sYoutubeLink)
                            <a class="footer__icons" target="_blank" href="{{$sYoutubeLink}}">
                                <x-svg-use slug="youtube"/>
                            </a>
                        @endif
                        @if($sVkSocialLink)
                            <a class="footer__icons" target="_blank" href="{{$sVkSocialLink}}">
                                <x-svg-use slug="vk-social"/>
                            </a>
                        @endif

                    </div>
                </div>
                <div class="footer__wrapper-contacts">
                    @if($sPhoneNumberByRussia)
                        <a class="text-body fw700 white mt-20 mt-0@md mb-5 d-block"
                           href="tel:{{$sPhoneNumberByRussia}}">{{$sPhoneNumberByRussia}}</a>
                        <p class="text-body primary-k3 mb-20">{{$data['dictionary']['free_calls_russia'] ?? 'free_calls_russia'}}</p>
                    @endif

                    @if($sPhoneNumber)
                        <a class="text-body fw700 white mb-20 d-block" href="tel:{{$sPhoneNumber}}">{{$sPhoneNumber}}</a>
                    @endif

                    @if($sOnlineChatWorkingHours)
                        <p class="text-body fw700 white mb-5">{{$data['dictionary']['online_chat'] ?? 'online_chat'}}</p>
                        <p class="text-body primary-k3 mb-40@xs">{{$sOnlineChatWorkingHours}}</p>
                    @endif
                </div>
            </div>
        </div>
        <hr class="footer__line"/>
        <div class="footer__block-bottom">
            <div class="footer__wrapper-subfooter">
                <div class="footer__wrap-logo"><a class="logo" href="{{ $logoHref }}" aria-label="Логотип сайта" tabindex="0"
                                                  title="Логотип">
                        <x-image :image-path="asset('/assets/images/logo/logo-ru-white.svg')"/>
                    </a>
                    <p class="text-disclaimer primary-k3 mt-20">
                        {!! $data['dictionary']['unicredit_bank_general_license'] ?? 'unicredit_bank_general_license' !!}
                    </p>
                </div>
                {{--            todo: скрыто до полной реализации английской версии--}}
{{--                <div class="dropdown footer__dropdown-language">--}}
{{--                    <div class="dropdown__head">--}}
{{--                        <div class="dropdown__text">{{$data['language']['name']}}</div>--}}
{{--                        @if(count($data['languages']) > 1)--}}
{{--                            <x-svg-use class="dropdown__icon" slug="arrow-dropdown"/>--}}
{{--                        @endif--}}
{{--                    </div>--}}
{{--                    @if(count($data['languages']) > 1)--}}
{{--                        <div class="dropdown__list">--}}
{{--                            @foreach($data['languages'] as $language)--}}
{{--                                <a class="dropdown__item" href="{{$language['url']}}">{{$language['name']}}</a>--}}
{{--                            @endforeach--}}
{{--                        </div>--}}
{{--                    @endif--}}
{{--                </div>--}}
            </div>
        </div>
    </div>
</footer>
