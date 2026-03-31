@php
    /**
    * @var \Tech\Various\Content\Views\Dto\CashbackDto $dto
    */
@endphp
<section @class(["cashback", $dto->settings->sectionClasses()])  id="{{ hash('adler32', $dto->id) }}">
    <div @class(['container', 'px-0' => $isTabContent ?? false])>
        <div class="row">
            <div class="col-4 col-4@xl col-5@lg col-5@md col-6@sm col-3@xs">
                <div class="cashback__info">
                    <h3 class="mb-15">{!! $dto->title !!}</h3>
                    @if(!empty($dto->description))
                        <p class="text-body mb-20@xs">{!! $dto->description !!}</p>
                    @endif
                    @if(!empty($dto->mainTitle))
                        <div class="cashback__card-info">
                            <p class="text-hero mb-10">{{ $dto->mainTitle }}<br>
                                @if(!empty($dto->mainAccent))
                                    <span class="cashback__accent">{{ $dto->mainAccent }}</span>
                                @endif
                            </p>
                            @if(!empty($dto->mainDescription))
                                <p class="text-body">{{ $dto->mainDescription }}</p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
            <div class="col-8 col-8@xl col-7@lg col-7@md col-6@sm col-3@xs mt-15@xs">
                <div class="cashback__partners">
                    <div class="cashback__partners-top">
                        @if($dto->partnersTitle)
                            <p class="text-title">{!! $dto->partnersTitle !!}</p>
                        @endif
                        @pushonce('cashbackIcon')
                            <x-svg-use slug="close" encode="true"/>
                        @endpushonce
                        @if($dto->partnersTooltip)
                            <span class="info">
                                <i class="info__img" data-tippy="&lt;p class=&quot;text-body&quot;&gt;{{ $dto->partnersTooltip }}&lt;/p&gt; &lt;button class=&quot;info__button-close&quot;&gt;@stack('cashbackIcon')&lt;/button&gt;" data-tippy-position="top-start" data-tippy-theme="info-theme" data-tippy-trigger="click"></i>
                            </span>
                        @endif
                    </div>
                    <div class="cashback__partners-wrap">
                        @foreach($dto->partners as $partner)
                            @continue($partner->translation_or_default->picture() === null)
                            <div class="cashback__item">
                                <x-image :image="$partner->translation_or_default->picture()"/>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
