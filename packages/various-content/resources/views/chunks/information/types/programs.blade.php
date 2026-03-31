<div class="tabs-features__list">
    @foreach($programs as $program)
        @php
            $template = $program->template ?: \Tech\Various\Content\Enums\Programs\ProgramCardTemplate::getDefault()->value;
        @endphp
        @include('various-content::chunks.programs.' . $template, [
                  'program' => $program,
                  'isLast' => $loop->last
              ])
    @endforeach
</div>
