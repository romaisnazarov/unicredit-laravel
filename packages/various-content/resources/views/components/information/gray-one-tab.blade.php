@php
    /**
     * @var \Tech\Various\Content\Views\Dto\InformationDto $dto
     * */
@endphp
<section @class(["tabs-info tabs bg-primary-k1 py-80 py-40@xs", $dto->settings?->sectionClasses()])  id="{{ hash('adler32', $dto->section_id) }}">
    @include('various-content::chunks.information.one_tab_container', [
           'title' => $dto->title,
           'info' => $dto->info,
           'settings' => $dto->settings
       ])
</section>
