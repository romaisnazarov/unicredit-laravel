@php
    /**
     * @var \Tech\Various\Content\Views\Dto\BannerListDto $dto
     */
@endphp

<section @class(["banner-tabs tabs", $dto->settings->sectionClasses()]) id="{{ hash('adler32', $dto->id) }}">
    <div class="container">
        @if($dto->title)
            <h2 class="section-headline mb-40 mb-20@xs">{{ $dto->title }}</h2>
        @endif
        <div class="tabs__buttons tabs__buttons_fix-width mb-40 mb-20@xs">
            @foreach($dto->banners as $banner)
                <button class="tabs__button @if($loop->first)js-tabs-button-active @endif" type="button"
                        data-tab="{{ hash('adler32', $banner->id) }}">
                    <span>{{ $banner->translation_or_default->tab_title }}</span>
                </button>
            @endforeach
        </div>
        @foreach($dto->banners as $banner)
            @php
                /**
                 * @var \Tech\Various\Content\Models\Banners\BannerTranslation $bannerTranslation
                 */
                $bannerTranslation = $banner->translation_or_default
            @endphp
            <div data-tab-content="{{ hash('adler32', $banner->id) }}">
                @include('various-content::chunks.banners.container.' . $banner->getAttribute('template'), [
                     'picture' => $bannerTranslation->picture(),
                     'title' => $bannerTranslation->title,
                     'description' => $bannerTranslation->description,
                     'button_caption' => $bannerTranslation->button_caption,
                     'button_link' => $bannerTranslation->button_link,
                     'settings' => $dto->settings,
                     'contentSettings' => $dto->contentSettings,
                     'icon_setting' =>$bannerTranslation->getAttribute('icon_setting'),
                 ])
            </div>
        @endforeach
    </div>
</section>
