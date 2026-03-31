@php
    /**
     * @var \Tech\Various\Content\Views\Dto\AccordionDto $dto
     */
@endphp
<div @class([
    "accordion",
    "border-top-k4" => $dto->isTopLine,
])>
    <div class="accordion__title-wrap">
        <p class="text-subtitle accordion__title">{{ $dto->title }}</p>
        <x-svg-use class="accordion__svg-icon" slug="arrow-dropdown"/>
    </div>
    <div class="accordion__body">
        <div class="accordion__content">
            <div class="accordion__text-wrap">
                @if(empty($dto->contents))
                    @if($dto->isRawText)
                        {!! $dto->text !!}
                    @else
                        <p class="text-body primary-k10">{!! $dto->text !!}</p>
                    @endif
                @else
                    <div class="content-margin">
                        @foreach($dto->contents as $content)
                            @include('various-content::chunks.editor.' . $content['type'], ['block' => $content])
                        @endforeach
                    </div>
                @endif
                @if(!empty($dto->documents))
                    <div class="documents">
                        <div class="documents__list">
                            @foreach($dto->documents as $document)
                                @php
                                    $attachment = reset($document['tod']['attachments']);
                                @endphp
                                <div class="document documents__item">
                                    <a class="document__link" href="{{ $attachment['url'] }}" target="_blank">
                                        <x-svg-use class="document__svg" slug="{{ $attachment['extension'] }}"/>
                                        <div class="document__info">
                                            <p class="text-body document__name">{!! $document['tod']['title'] !!}</p>
                                            <p class="text-disclaimer primary-k7 document__size">{{ $attachment['human_size'] ?? '' }}</p>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
                @if(!empty($dto->buttons))
                    @foreach($dto->buttons as $btn)
                        @php
                            $btnTarget = '_self';
                            if (!empty($btn['target_blank'])) {
                                $btnTarget = (bool)$btn['target_blank'] === true ? '_blank' : '_self';
                            }
                        @endphp
                            <a class="button button_text-button mt-auto mr-auto"
                               href="{{ $btn['link'] }}" target="{{ $btnTarget }}">{{ $btn['name'] }}
                                <x-svg-use class="button__icon" slug="arrow-right"/>
                            </a>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>
