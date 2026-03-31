@php
    /**
     * @var \Tech\Various\Content\Views\Dto\InformationDto $dto
     * */
@endphp

@include('various-content::chunks.information.types.informationItem.accordion_row_container', [
       'title' => $dto->title,
       'info' => $dto->info,
       'settings' => $dto->settings
])
