@php
    /** @var \Tech\Various\Content\Models\Programs\Program $program */
        if($program->tod === null){
            return;
        }
@endphp

<div class="details">
    <div class="container">
        <div class="card-card-detail">
            <div class="row rg-20">
                <div class="col-4 col-3@xs">
                    <div class="card-detail__left">
                        @include('various-content::chunks.programs.content.image_or_title', [
                            'picture' => $program->tod->picture(),
                            'title' => $program->tod->title
                        ])
                    </div>
                </div>
                <div class="col-8 col-3@xs">
                    @include('various-content::chunks.programs.content.base', [
                    'data' => [
                      'title' => $program->tod->picture()->isNotEmpty() ? $program->tod->title : null,
                      'description' => $program->tod->short_description,
                      'buttons' => $program->tod->buttons,
                      'position_name' => 'right',
                      'content' => $program->contents_tod,
                      'settings' => $program->tod->settings,
                    ]
                    ])
                </div>
            </div>
        </div>
    </div>
</div>
