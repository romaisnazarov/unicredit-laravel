@php
    /** @var \Tech\Various\Content\Models\Programs\Program $program */
        if($program->tod === null){
            return;
        }
@endphp

<div class="card-feature">
    <div class="card-feature__content">
        <div class="card-feature__left">
            @include('various-content::chunks.programs.content.image_or_title', [
                'picture' => $program->tod->picture(),
                'title' => $program->tod->title
            ])
        </div>
        <div class="card-feature__right">
            @include('various-content::chunks.programs.content.base', [
            'data' => [
              'title' => $program->tod->picture()->isNotEmpty() ? $program->tod->title : null,
              'description' => $program->tod->short_description,
              'buttons' => $program->tod->buttons,
              'position_name' => 'right',
              'content' => $program->contents_tod ?? $program->tod->content,
              'settings' => $program->tod->settings,
            ]
            ])
        </div>
    </div>
</div>
