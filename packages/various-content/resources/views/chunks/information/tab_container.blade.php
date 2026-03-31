@php
    /**
     * @var Tech\Various\Content\Views\Dto\InformationDto $dto
     */
    $isHidden = $dto->settings->isHidden();
@endphp
<div class="container">
    @if(!$isHidden)
        <h2 class="h3 primary-k10 mb-40 mb-20@xs">{!! $title !!}</h2>
    @endif
    <div class="row">
        <div class="col-4 col-3@xs">
            <div @class([
                "tabs__buttons tabs__buttons_vertical mb-20@xs",
                "tabs__buttons_vertical-mobile" => $isVerticalMobile ?? false
            ]) class=>
                @foreach($info as $tab)
                    <button @class([
                            'tabs__button',
                            'js-tabs-button-active' => $loop->first
                        ]) type="button" data-tab="{{ hash('adler32', $tab->getKey()) }}">
                        <span>{!! $tab->getAttribute('tab')->getAttribute('tod')->getAttribute('title') !!}</span>
                    </button>
                @endforeach

            </div>
        </div>
        <div class="col-8 col-3@xs">
            @foreach($info as $tab)
                <div data-tab-content="{{ hash('adler32', $tab->getKey()) }}">
                    <div class="tabs-info__content">
                        @foreach($tab->getAttribute('items') as $item)
                            @if(!$item->getAttribute('view_data') || !$item->getAttribute('view_data')->getData())
                                @continue
                            @endif

                            @include($item->getAttribute('view_data')->getTemplate(), $item->getAttribute('view_data')->getData())
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
