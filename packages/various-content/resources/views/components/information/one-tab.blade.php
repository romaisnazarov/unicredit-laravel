@php
    /**
     * @var \Tech\Various\Content\Views\Dto\InformationDto $dto
     * */
@endphp

<section @class([
    "tabs-info tabs",
    $dto->settings?->sectionClasses(),
    "bg-primary-k1" => (bool)$dto->settings?->getAdditionalByDot('bg_primary') ?? false
    ])  id="{{ hash('adler32', $dto->section_id) }}">
    @include('various-content::chunks.information.one_tab_container', [
           'title' => $dto->title,
           'info' => $dto->info,
           'settings' => $dto->settings
       ])
</section>
