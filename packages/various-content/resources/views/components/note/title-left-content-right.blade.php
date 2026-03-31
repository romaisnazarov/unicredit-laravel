@php
    /**
    * @var \Tech\Various\Content\Views\Dto\NoteDto $dto
    */
@endphp

<section @class([
        "details",
        $dto->settings->sectionClasses(),
        "bg-primary-k1" => $dto->settings->backgroundPrimarySettings()
    ]) id="{{ hash('adler32', $dto->id) }}">
    <div class="container">
        <div class="card-detail">
            <div class="row rg-20">
                <div class="col-4 col-3@xs">
                    @if(!$dto->settings->isHidden())
                        <div class="card-detail__left">
                            <h3 class="section-headline">{!! $dto->title !!}</h3>
                        </div>
                    @endif
                </div>
                <div class="col-8 col-3@xs">
                    <div class="card-detail__right">
                        <div class="content-margin">
                            @foreach($dto->content['blocks'] as $block)
                                @include('various-content::chunks.editor.' . $block['type'], ['block' => $block])
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
