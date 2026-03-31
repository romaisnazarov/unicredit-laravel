@php
use Tech\Various\Content\Enums\Banners\BannerCardTemplate;
    /** @var \Tech\Various\Content\Views\Dto\BannerListDto $dto */
    $columns = $dto->settings->getCountColumns();
    $showTitle = !empty($dto->title) && !$dto->settings->isHidden();
    $hasMainLink = !empty($dto->data['button_caption']) && !empty($dto->data['button_link']);

    $cardTemplate = $dto->banners->first()?->template;
    $isSolidTemplate = in_array($cardTemplate, [
        BannerCardTemplate::SOLID->value,
        BannerCardTemplate::SOLID_SMALL->value,
        BannerCardTemplate::SOLID_BIG->value,
        BannerCardTemplate::SOLID_HIGH->value,
        BannerCardTemplate::SOLID_SMALL_WITH_BUTTON->value,
    ], true);
@endphp
<section @class(["universal-cards", $dto->settings->sectionClasses()]) id="{{ hash('adler32', $dto->id) }}">
    <div class="container">
        @if($showTitle)
            <div class="row mb-40 mb-20@xs">
                <div @class(['col-12' => !$hasMainLink , 'col-4 col-3@xs' => $hasMainLink])>
                    <h3 @class(['section-headline universal-cards__heading', 'mb-15@xs' => $hasMainLink])>{!! $dto->title !!}</h3>
                </div>
                @if($hasMainLink)
                    <div class="col-8 col-3@xs">
                        <a class="button button_text-button ml-auto ml-0@xs" href="{{ $dto->data['button_link'] }}">
                            {!! $dto->data['button_caption'] !!}
                            <x-svg-use class="button__icon" slug="arrow-right"/>
                        </a>
                    </div>
                @endif
            </div>
        @endif

        <div @class([
                    'row universal-cards__row rg-40',
                    'rg-15@xs' => $isSolidTemplate
                    ])>
            @foreach($dto->banners as $banner)
                @php($bannerTranslation = $banner->translation_or_default)
                <div @class([
                    'col-6 col-3@xs' => $columns === 2,
                    'col-4 col-3@xs' => $columns === 3
                    ])>
                    @include('various-content::chunks.banners.base-cards.' . $banner->getAttribute('template'), [
                     'picture' => $bannerTranslation->picture(),
                     'title' => $bannerTranslation->title,
                     'description' => $bannerTranslation->description,
                     'button_caption' => $bannerTranslation->button_caption,
                     'button_link' => $bannerTranslation->button_link,
                    ])
                </div>
            @endforeach
        </div>
    </div>
</section>
