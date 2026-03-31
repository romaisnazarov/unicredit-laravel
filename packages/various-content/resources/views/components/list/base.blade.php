@php
    /**
     * @var $data
     * @var \Tech\Page\Builder\Model\PageBuilders\SectionSettings $settings
     */
    $settings = $data['settings'];
@endphp
<section @class(["information-list", $settings->sectionClasses()])  id="{{ hash('adler32', $data['id']) }}">
    <div class="container">
        <ul>
            @foreach($data['list'] as $listItem)
                <li>{!! $listItem['text'] !!}</li>
            @endforeach
        </ul>
    </div>
</section>
