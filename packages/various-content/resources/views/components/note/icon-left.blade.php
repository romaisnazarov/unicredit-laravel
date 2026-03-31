@php
    /**
    * @var \Tech\Various\Content\Views\Dto\NoteDto $dto
    * @var \Tech\Various\Content\Views\Settings\NoteSettings $settings
    */
    $showTitle = !empty($dto->title) && !$dto->settings->isHidden();
    $picture = $dto->picture;
@endphp
<section @class(['info-card', $dto->settings->sectionClasses()]) id="{{ hash('adler32', $dto->id) }}">
    <div class="container">
        <div class="row info-card__row">
            <div class="col-12">
                <div class="card-info">
                    <div class="card-info__top">
                        @if($showTitle)
                            <p class="text-hero">{!! $dto->title !!}</p>
                        @endif
                            @if($picture->isNotEmpty())
                                <x-picture class="card-info__picture" :attachments="$picture"/>
                            @endif
                            @if(!empty($dto->content['blocks']))
                                <div class="mb-0">
                                    @foreach($dto->content['blocks'] as $content)
                                        @include('various-content::chunks.editor.' . $content['type'], ['block' => $content])
                                    @endforeach
                                </div>
                            @elseif(!empty($dto->content))
                                @include('various-content::chunks.content-constructor.base', [
                                    'data' => ['content' => $dto->content]
                                ])
                            @endif
                        @if(!empty($dto->notes))
                            <ul class="list">
                                @foreach($dto->notes as $note)
                                    <li>{!! $note['text'] ?? '' !!}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
