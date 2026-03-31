@php
    /**
     * @var array $data
     * @var \Tech\Page\Builder\Model\PageBuilders\SectionSettings $settings
     * */

    $settings = $data['settings'];
    $classes = $settings->sectionClasses()
@endphp
<section @class([
    "section-name bg-primary-t4 py-20",
    !empty($classes) ? $classes : "mb-40"
]) id="{{ hash('adler32', $data['id']) }}">
    <div class="container">
        <div class="section-name__container">
					<span class="tag tag_turquoise section-name__tag">UNICREDIT
					</span>
            <h3 class="section-headline primary-t2 section-name__heading">{{ $data['title'] }}</h3>
        </div>
    </div>
</section>
