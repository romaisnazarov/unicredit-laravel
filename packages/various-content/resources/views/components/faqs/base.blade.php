@php
    /**
     * @var \Tech\Various\Content\Views\Dto\ApprecriationDto $dto
     */
@endphp

<section @class(["faq", $dto->settings->sectionClasses()])  id="{{ hash('adler32', $dto->id) }}">
    <div class="container">
        <div class="row">
            <div class="col-4 col-3@xs">
                <h3 class="mb-20@xs">{!! $dto->title !!}</h3>
            </div>
            <div class="col-8 col-7@sm col-3@xs offset-1@sm offset-0@xs">
                @includeWhen($dto->chunk_name== 'rows', 'various-content::chunks.faqs.rows', $dto)
                @includeWhen($dto->chunk_name == 'faq_heading', 'various-content::chunks.faqs.grouped', $dto)
            </div>
        </div>
    </div>
</section>
