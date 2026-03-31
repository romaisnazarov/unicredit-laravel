@php
    /**
      *@var array $data
     * @var \Illuminate\Support\Collection $items
     * @var \Tech\Page\Builder\Model\PageBuilders\SectionSettings $settings
      * */
    $title = $data['title'] ?? null;
    $items = $data['items'] ?? collect();
    $settings = $data['settings'];
@endphp

<section @class(["faq", $settings->sectionClasses()])  id="{{ hash('adler32', $data['id']) }}">
    <div class="container">
        <div class="row">
            @if(!$settings->isHidden())
                <div class="col-4 col-3@xs">
                    @if($title)
                        <h3 class="section-headline mb-20@xs">{!! $title !!}</h3>
                    @endif
                </div>
            @endif
            <div @class([
                'offset-1@sm offset-0@xs',
                'col-8 col-7@sm col-3@xs' => !$settings->isHidden(),
                'col-12' => $settings->isHidden()
            ])>
                <div class="faq__accordions-wrapper">
                    <div class="faq__accordion">
                        @foreach($items as $item)
                            @php
                                /**
                                 * @var \Tech\Various\Content\Models\Faq\FaqTranslation $tod
                                 * */
                                $tod = $item->getAttribute('tod');
                                $content = is_string($tod->getAttribute('content')) ? json_decode($tod->getAttribute('content'), true) : [];
                            @endphp
                            <div class="accordion">
                                <div class="accordion__title-wrap">
                                    <x-picture class="accordion__picture" image-class="accordion__image"
                                               :attachments="$tod->picture()"/>
                                    <p class="text-subtitle accordion__title">{!! $tod->getAttribute('title') !!}</p>
                                    <x-svg-use class="accordion__svg-icon" slug="arrow-dropdown"/>
                                </div>
                                <div class="accordion__body">
                                    <div class="accordion__content">
                                        <div class="accordion__text-wrap">
                                            @if(isset($content['blocks']))
                                                <div class="content-margin">
                                                    @foreach($content['blocks'] as $block)
                                                        @include('various-content::chunks.editor.' . $block['type'], ['block' => $block])
                                                    @endforeach
                                                </div>
                                            @endif
                                            @php
                                                $documents = $item->getAttribute('documents') ?? collect();
                                            @endphp
                                            @if($documents->isNotEmpty())
                                                <div class="documents">
                                                    <div class="documents__list">
                                                        @foreach($documents as $document)
                                                            @php
                                                                $attachment = $document->tod->attachments->first() ?? null;
                                                            @endphp
                                                            @if($attachment)
                                                                <div class="document documents__item">
                                                                    @php
                                                                        $originalName = $attachment->original_name ?? null;
                                                                        $humanSize = \Tech\Various\Content\Services\Documents\DocumentService::formatFileSize($attachment->size) ?? '';
                                                                    @endphp
                                                                    <a class="document__link"
                                                                       href="{{ $originalName ? url('/documents/' . rawurlencode($originalName)) : ($attachment->url ?? '#') }}"
                                                                       target="_blank">
                                                                        <x-svg-use class="document__svg"
                                                                                   slug="{{ $attachment->extension }}"/>
                                                                        <div class="document__info">
                                                                            <p class="text-body document__name">{!! $document->tod->title ?? '' !!}</p>
                                                                            <p class="text-disclaimer primary-k7 document__size">{{ $humanSize }}</p>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
