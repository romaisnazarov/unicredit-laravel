@php
    /** @var \Tech\Various\Content\Views\Dto\EditorDto $dto */
@endphp
<section @class([
        "details",
        $dto->settings?->sectionClasses(),
        "bg-primary-k1" => (bool)$dto->settings?->getAdditionalByDot('bg_primary') ?? false,
    ]) id="{{ hash('adler32', $dto->id) }}">
    <div class="col-12 col-3@xs">
        <div class="content-margin margin: auto">
            @foreach($dto->content as $content)
                @include('various-content::chunks.editor.' . $content['type'], ['block' => $content])
            @endforeach
        </div>
    </div>
</section>
