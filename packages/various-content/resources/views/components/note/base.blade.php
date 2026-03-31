@php
    /**
     * @var \Tech\Various\Content\Views\Dto\NoteDto $dto
     */
    $settings = $dto->settings;
    $showTitle = !empty($dto->title) && !$settings->isHidden();
@endphp

<section @class(['info-card', $settings->sectionClasses()]) id="{{ hash('adler32', $dto->id) }}">
    <div class="container">
        <div class="row rg-40 rg-15@xs universal-cards__row">
            <div class="col-12 col-3@xs">
                <div class="card-info">
                    @if($showTitle)
                        <div class="card-info__top">
                            <x-svg-use class="card-info__top-icon mb-5" slug="svg-info"/>
                            <p class="text-title">{!! $dto->title !!}</p>
                        </div>
                    @endif
                    @if(!empty($dto->content))
                        <div class="card-info__bottom">
                            @if(!empty($dto->content['blocks']))
                                <div class="content-margin">
                                    @foreach($dto->content['blocks'] as $content)
                                        @include('various-content::chunks.editor.' . $content['type'], ['block' => $content])
                                    @endforeach
                                </div>
                            @else
                                @include('various-content::chunks.content-constructor.base', [
                                    'data' => ['content' => $dto->content]
                                ])
                            @endif
                        </div>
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
</section>
