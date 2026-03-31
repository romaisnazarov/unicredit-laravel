@php
    /** @var \Tech\Page\Builder\Model\PageBuilders\SectionSettings $settings */
@endphp
<section @class(['faq', $settings?->sectionClasses()]) id="{{ hash('adler32', $dto->section_id) }}">
    <div class="container">
        <div class="row">
            <div class="col-4 col-3@xs">
                <h3 class="section-headline mb-20@xs">{!! $title !!}</h3>
            </div>
            <div class="col-8 col-7@sm col-3@xs offset-1@sm offset-0@xs">
                <div class="faq__accordions-wrapper">
                    <div class="faq__accordion">
                        @foreach($info as $tab)
                            @php
                                /** @var \Tech\Various\Content\Models\Information\InformationTabSort $tab */
                            @endphp
                            <div
                                @class(['accordion', 'border-top-k4' => $loop->first])">
                                <div class="accordion__title-wrap">
                                    <p class="text-subtitle accordion__title">
                                        {!! $tab->title !!}
                                    </p>
                                    <x-svg-use class="accordion__svg-icon" slug="arrow-dropdown"/>
                                </div>
                                <div class="accordion__body">
                                    <div class="accordion__content content-margin">
                                        <div class="accordion__text-wrap">
                                            @include('various-content::chunks.information.core.show_tab_items', compact('tab'))
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
