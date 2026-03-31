@php
    /**
     * @var $data
     * @var \Tech\Various\Content\Models\News\NewsTag $tag
     * @var \Tech\Page\Builder\Model\PageBuilders\SectionSettings $settings
     */
    $settings = $data['settings'];
    $newsData = $data;
@endphp

<section @class(["news-content", $settings->sectionClasses()]) id="{{ hash('adler32', $data['id']) }}">
    <div class="container">
        <div class="row">
            <div class="col-8 col-12@sm col-3@xs mx-auto">
                <h2 class="section-title">{!! html_entity_decode($newsData['title']) !!}</h2>
                <div class="news-content__wrap-tag-date">
                    @foreach($newsData['tags'] as $tag)
                        @php($icon = $tag->getIcon())
                        <span @class([
                            "tag",
                            $tag->getColor()?->class(),
                            "tag_with-icon" => !empty($icon)
                        ])>{{ $tag->title }}
                            @if($icon)
                                <x-svg-use slug="{{ $icon }}"/>
                            @endif
                        </span>
                    @endforeach
                    <p>{{$newsData['date']}}</p>
                </div>
                <x-picture class="d-block mb-30 mb-20@xs" :attachments="$newsData['picture_detail']"/>
                <div class="news-content__wrap-part">
                    @foreach($newsData['contents'] as $content)
                        @include('various-content::chunks.new-detail.editor.' . $content['type'], ['block' => $content])
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
