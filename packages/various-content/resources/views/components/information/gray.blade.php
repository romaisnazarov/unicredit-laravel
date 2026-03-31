@php
    /**
         * @var \Tech\Various\Content\Views\Dto\InformationDto $dto
         * */

$isVerticalMobile = Tech\Various\Content\Enums\TabsType::isColumn($dto->tab_mobile_type)
@endphp

<section @class(["tabs-info tabs pt-80 pt-40@xs pb-80 pb-40@xs bg-primary-k1", $dto->settings?->sectionClasses()])  id="{{ hash('adler32', $dto->section_id) }}">
    @include('various-content::chunks.information.tab_container', [
           'title' => $dto->title,
           'info' => $dto->info,
           'isVerticalMobile' => $isVerticalMobile,
       ])
</section>
