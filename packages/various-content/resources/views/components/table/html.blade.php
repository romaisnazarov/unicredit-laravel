@php
    /**
     * @var \Tech\Various\Content\Views\Dto\TableDto $dto
     */
@endphp

<section @class(['tabular-data', $dto->settings?->sectionClasses()]) id="{{ hash('adler32', $dto->id) }}">
    <div class="container">
        @if($dto->settings->is_hidden !== true)
            <h3 class="section-headline mb-40 mb-20@xs">{!! html_entity_decode($dto->title) !!}</h3>
        @endif
        <div @class([
                "table",
                $dto->tableClass
            ])>
            {!! $dto->source !!}
        </div>
    </div>
</section>
