@php
    /**
     * @var \Tech\Various\Content\Views\Settings\NoteSettings $settings
     * @var \Tech\Various\Content\Views\Dto\InformationDto $dto
     */

$title = !$dto->settings->isHidden() && $dto->title ? $dto->title : null;
$isVerticalMobile = \Tech\Various\Content\Enums\TabsType::isColumn($dto->tab_mobile_type);
@endphp

<section @class([
        "tabs-info tabs",
        $dto->settings?->sectionClasses(),
        "bg-primary-k1" => (bool)$dto->settings?->getAdditionalByDot('bg_primary') ?? false
    ])  id="{{ hash('adler32', $dto->section_id) }}">
    @include('various-content::chunks.information.tab_container', [
           'title' => $title,
           'info' => $dto->info,
           'isVerticalMobile' => $isVerticalMobile,
       ])
</section>
