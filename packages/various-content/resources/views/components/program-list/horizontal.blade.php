@php
    /** @var \Tech\Various\Content\Views\Dto\ProgramsListDto $dto */
        $showTitle = !empty($dto->title) && !$dto->settings->isHidden();
        $settings = $dto->settings;
@endphp

<section @class(['universal-cards', $settings->sectionClasses()]) id="{{ hash('adler32', $dto->id) }}">
    <div class="container">
        @if($showTitle)
            <div class="row mb-40 mb-20@xs">
                <div class="col-12">
                    <h3 class="universal-cards__heading">{!! $dto->title ?? '' !!}</h3>
                </div>
            </div>
        @endif
        <div class="row rg-40 rg-15@xs universal-cards__row">
            @foreach($dto->programs as $program)
                @include('various-content::chunks.programs.vertical_card', [
                    'program' => $program,
                    'columns' => $settings->getCountColumns(),
                    'height' => $settings->getHeight(),
                ])
            @endforeach
        </div>
    </div>
</section>
