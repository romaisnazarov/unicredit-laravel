@php
    /** @var \Tech\Various\Content\Views\Dto\EditorDto $dto */
    $isHidden = $dto->settings->isHidden()
@endphp

<section @class([
        "details",
        $dto->settings?->sectionClasses(),
        "bg-primary-k1" => (bool)$dto->settings?->getAdditionalByDot('bg_primary') ?? false,
    ]) id="{{ hash('adler32', $dto->id) }}">
    <div @class(['container' => !$isHidden])>
        <div class="card-detail">
            <div class="row rg-20">
                @if(!$isHidden)
                    <div class="col-4 col-3@xs">
                        <div class="card-detail__left">
                            <h3 class="section-headline">{!! $dto->title !!}</h3>
                        </div>
                    </div>
                @endif

                <div @class(['col-8 col-3@xs' => !$isHidden])>
                    <div class="card-detail__right">
                        <div class="content-margin">
                            @foreach($dto->content as $content)
                                @include('various-content::chunks.editor.' . $content['type'], ['block' => $content])
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
