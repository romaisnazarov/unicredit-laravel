@php
    /**
     * @var \Tech\Various\Content\Views\Dto\NewsListDto $dto
     * @var \Tech\Various\Content\Models\News\NewsTranslation $firstNewsTranslation
     */
     $firstNewsTranslation = $dto->firstNews->tod;
     $withPicture = !$firstNewsTranslation->picture()->isEmpty();
     $allNews = collect([$dto->firstNews])->merge($dto->news);
@endphp
<section @class(["news", $dto->settings->sectionClasses()]) id="{{ hash('adler32', $dto->id) }}">
    <div class="container">
        <div class="row mb-40 mb-20@xs">
            <div class="col-12 col-3@xs d-flex">
                <h3 class="section-headline news__heading">{{ $dto->title }}</h3>
                @if($dto->dictionary->has('all_news'))
                    <a class="button button_text-button ml-auto" href="{{ route('news') }}">
                        {{ $dto->dictionary->get('all_news') }}
                        <x-svg-use class="button__icon" slug="arrow-right"/>
                    </a>
                @endif
            </div>
        </div>
        @if($withPicture)
            <div class="row">
                <div class="col-6 col-3@xs">
                    <div class="news__wrapper">
                        <x-picture image-class="news__img" :attachments="$firstNewsTranslation->picture()"/>
                        @if(!empty($dto->firstNews->tags))
                            @foreach($dto->firstNews->tags as $firstNewsTag)
                                @php $icon = $firstNewsTag->getIcon() @endphp
                                <span @class([
                                    "tag news__tag",
                                    $firstNewsTag->getColor()?->class(),
                                    "tag_with-icon" => !empty($icon)
                                ])>
                                    {{ $firstNewsTag->title }}
                                    @if($icon)
                                        <x-svg-use slug="{{ $icon }}"/>
                                    @endif
                                </span>
                            @endforeach
                        @endif
                        <div class="news__wrapper-text">
                            <p class="text-hero mt-20 mt-0@xs">
                                {!! $firstNewsTranslation->title !!}
                            </p>
                            @if(!empty($firstNewsTranslation->short_description) )
                                <p class="text-body mt-15 d-none@xs">
                                    {!! $firstNewsTranslation->short_description !!}
                                </p>
                            @endif
                        </div>
                        <div class="news__wrapper-info">
                            <div class="news__wrapper-date">
                                @if(!empty($dto->firstNews->tags))
                                    @foreach($dto->firstNews->tags as $firstNewsTag)
                                        @php $icon = $firstNewsTag->getIcon() @endphp
                                        <span @class([
                                            "tag d-none d-block@xs",
                                            $firstNewsTag->getColor()?->class(),
                                            "tag_with-icon" => !empty($icon)
                                        ])>
                                            {{ $firstNewsTag->title }}
                                            @if($icon)
                                                <x-svg-use slug="{{ $icon }}"/>
                                            @endif
                                        </span>
                                    @endforeach
                                @endif
                                @if(!empty($firstNewsTranslation->date))
                                    <p class="text-disclaimer primary-k7">
                                        {{ $firstNewsTranslation->date->format('d.m.Y') }}
                                    </p>
                                @endif
                            </div>
                            @if($dto->dictionary->has('read'))
                                <a class="button button_text-button" href="{{ route('news.detail', ['slug' => $dto->firstNews->slug]) }}">
                                    {{ $dto->dictionary->get('read') }}
                                    <x-svg-use class="button__icon" slug="arrow-right"/>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-6 col-3@xs">
                    <div class="news__item-wrapper">
                        @foreach($dto->news as $news)
                            @php
                                /** @var \Tech\Various\Content\Models\News\NewsTranslation $newsTranslation */
                                 $newsTranslation = $news->tod;
                            @endphp
                            <div class="news__item">
                                <p class="text-hero text-overflow-2">{!! $newsTranslation->title !!}</p>
                                <div class="news__item-content">
                                    <div class="news__item-date">
                                        @if(!empty($news->tags))
                                            @foreach($news->tags as $tag)
                                                @php $icon = $tag->getIcon() @endphp
                                                <span @class([
                                                    "tag",
                                                    $tag->getColor()?->class(),
                                                    "tag_with-icon" => !empty($icon)
                                                ])>
                                                    {{ $tag->title }}
                                                    @if($icon)
                                                        <x-svg-use slug="{{ $icon }}"/>
                                                    @endif
                                                </span>
                                            @endforeach
                                        @endif
                                        @if(!empty($newsTranslation->date))
                                            <p class="text-disclaimer primary-k7">
                                                {{ $newsTranslation->date->format('d.m.Y') }}
                                            </p>
                                        @endif
                                    </div>
                                    @if($dto->dictionary->has('read'))
                                        <a class="button button_text-button" href="{{ route('news.detail', ['slug' => $news->slug]) }}">
                                            {{ $dto->dictionary->get('read') }}
                                            <x-svg-use class="button__icon" slug="arrow-right"/>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @else
            @php
                $allNews = collect([$dto->firstNews])->merge($dto->news);
            @endphp
            <div class="row">
                <div class="col-12 col-3@xs">
                    <div class="news__item-wrapper">
                        @foreach($allNews as $news)
                            @php
                                /** @var \Tech\Various\Content\Models\News\NewsTranslation $newsTranslation */
                                 $newsTranslation = $news->tod;
                            @endphp
                            <div class="news__item">
                                <p class="text-hero text-overflow-2">{!! $newsTranslation->title !!}</p>
                                <div class="news__item-content">
                                    <div class="news__item-date">
                                        @if(!empty($news->tags))
                                            @foreach($news->tags as $tag)
                                                @php $icon = $tag->getIcon() @endphp
                                                <span @class([
                                                    "tag",
                                                    $tag->getColor()?->class(),
                                                    "tag_with-icon" => !empty($icon)
                                                ])>
                                                    {{ $tag->title }}
                                                    @if($icon)
                                                        <x-svg-use slug="{{ $icon }}"/>
                                                    @endif
                                                </span>
                                            @endforeach
                                        @endif
                                        @if(!empty($newsTranslation->date))
                                            <p class="text-disclaimer primary-k7">
                                                {{ $newsTranslation->date->format('d.m.Y') }}
                                            </p>
                                        @endif
                                    </div>
                                    @if($dto->dictionary->has('read'))
                                        <a class="button button_text-button" href="{{ route('news.detail', ['slug' => $news->slug]) }}">
                                            {{ $dto->dictionary->get('read') }}
                                            <x-svg-use class="button__icon" slug="arrow-right"/>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
