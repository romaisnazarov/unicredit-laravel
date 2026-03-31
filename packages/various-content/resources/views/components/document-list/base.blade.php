@php
    /**
     * @var \Tech\Various\Content\Views\Dto\DocumentListDto $dto
     */
    if (!isset($dto->documents)){
        return;
    }
@endphp

<section @class([
    "documents-info", $dto->settings?->sectionClasses(),
     "bg-primary-k1" => (bool)$dto->settings?->backgroundPrimarySettings() ?? false,
    ]) id="{{ hash('adler32', $dto->id) }}">
    <div class="container">
        @if(!$dto->settings->isHidden())
            <h3 class="section-headline mb-40 mb-20@xs">{!! $dto->title !!}</h3>
        @endif
        @include('various-content::chunks.documents.documents', [
            'documents' => $dto->documents->toArray()
        ])
        @if($dto->description)
            <p class="text-body mt-40 mt-20@xs">{!! $dto->description !!}</p>
        @endif
    </div>
</section>
