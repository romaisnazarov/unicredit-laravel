@php
    /**
     * @var \Tech\Various\Content\Views\Dto\ProgramsListDto $dto
     */
    $showTitle = !empty($dto->title) && !$dto->settings->isHidden();
@endphp
<section @class(["universal-cards", $dto->settings?->sectionClasses()]) id="{{ hash('adler32', $dto->id) }}">
    <div class="container">
        @if($showTitle)
            <div class="row mb-40 mb-20@xs">
                <div class="col-12">
                    <h3 class="universal-cards__heading">{!! $dto->title ?? '' !!}</h3>
                </div>
            </div>
        @endif
        <div class="row rg-15 universal-cards__row">
            @php($template = \Tech\Various\Content\Enums\Programs\ProgramCardTemplate::getDefault()->value)
            @foreach($dto->programs as $program)
                <div class="col-12 col-3@xs">
                    @include('various-content::chunks.programs.' . $template, [
                        'program' => $program,
                    ])
                </div>
            @endforeach
        </div>
    </div>
</section>
