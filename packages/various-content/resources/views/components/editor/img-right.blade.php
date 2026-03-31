@php
    /** @var \Tech\Various\Content\Views\Dto\EditorDto $dto */
@endphp
<section @class(["details", $dto->settings?->sectionClasses()]) id="{{ hash('adler32', $dto->id) }}">
    <div class="container">
        <div class="card-detail">
            <div class="row rg-20">
                <div class="col-6 col-3@xs">
                    @if(!$dto->settings->isHidden())
                        <div class="card-detail__left">
                            <h3 class="section-headline mb-15">{!! $dto->title !!}</h3>
                        </div>
                    @endif
                    @foreach($dto->content as $content)
                        @if($content['type'] !== 'responsive_image')
                            @include('various-content::chunks.editor.' . $content['type'], ['block' => $content])
                        @endif
                    @endforeach
                </div>
                <div class="col-6 col-3@xs">
                    <div class="card-detail__left">
                        <div class="content-margin">
                            @foreach($dto->content as $content)
                                @if($content['type'] === 'responsive_image')
                                    @include('various-content::chunks.editor.' . $content['type'], ['block' => $content])
                                @endif
                            @endforeach
                        </div>
                        @if($dto->button_link && $dto->button_caption)
                            <a class="button button_text-button mt-20@xs" href="{{ $dto->button_link }}">
                                {{ $dto->button_caption }}
                                <x-svg-use class="button__icon" slug="arrow-right"/>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
