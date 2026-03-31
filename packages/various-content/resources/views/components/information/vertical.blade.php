@php
    /**
     * @var \Tech\Various\Content\Views\Dto\InformationDto $dto
     * */

$isVerticalMobile = \Tech\Various\Content\Enums\TabsType::isColumn($dto->tab_mobile_type);
$sectionClass = $sectionClass ?? 'tabs-data';
$hideTitle = $dto->settings->isHidden();
@endphp

<section @class([
            $sectionClass,
            "tabs",
            $dto->settings?->sectionClasses()
        ])  id="{{ hash('adler32', $dto->section_id) }}">
    @include('various-content::chunks.information.tab_vertical_container', [
           'title' => $dto->title,
           'info' => $dto->info,
           'hideTitle' => $hideTitle,
           'tabCount' => $dto->tab_count,
           'isVerticalMobile' => $isVerticalMobile,
           'tabMoreCaption'=> $dto->dictionary['more'] ?? ''
       ])
</section>

