@php
    /** @var \Tech\Various\Content\Views\Dto\EditorDto $dto */
@endphp
<section @class([
        "details",
        $dto->settings?->sectionClasses(),
        "bg-primary-k1" => (bool)$dto->settings?->getAdditionalByDot('bg_primary') ?? false,
    ]) id="{{hash('adler32',$dto->id)}}">
    <div class="container">
        <div class="card-detail">
            <div class="row rg-20">
                @if(!$dto->settings->isHidden())
                    <div class="col-4 col-3@xs">
                        <h3 class="section-headline">{!! $dto->title !!}</h3>
                    </div>
                @endif
                <div class="col-12 col-3@xs">
                    <div class="content-margin">
                        @foreach($dto->content as $content)
                            @include('various-content::chunks.editor.' . $content['type'], ['block' => $content])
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
</section>
