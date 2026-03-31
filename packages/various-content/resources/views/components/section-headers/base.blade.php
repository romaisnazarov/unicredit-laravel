@php
    /**
     * @var array $data
     * @var \Tech\Page\Builder\Model\PageBuilders\SectionSettings $settings
     * */

    $settings = $data['settings'];
    $classes = $settings->sectionClasses(false)
@endphp
<section @class([
    "section-name bg-primary-k1 py-20",
    !empty($classes) ? $classes : "mb-40"
]) id="{{ hash('adler32', $data['id']) }}">
    <div class="container">
        <div class="section-name__container">
            <p class="text-title primary-k7 ml-20 section-name__text">{{ $data['title'] }}</p>
        </div>
    </div>
</section>
