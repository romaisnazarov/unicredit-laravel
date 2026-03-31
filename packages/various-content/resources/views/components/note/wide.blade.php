@php
    /**
     * @var \Tech\Various\Content\Views\Dto\NoteDto $dto
     */
@endphp
<section @class(["universal-cards bg-primary-k1", $dto->settings->sectionClasses()]) id="{{ hash('adler32', $dto->id) }}">
    <div class="container">
        <div class="row universal-cards__row">
            <div class="col-12 col-3@xs">
                <div class="card-simple px-25 px-15@xs justify-content-center">
                    @if(!empty($dto->content['blocks']))
                        <div class="mb-0">
                            @foreach($dto->content['blocks'] as $content)
                                <div class="py-80">
                                    @include('various-content::chunks.editor.' . $content['type'], ['block' => $content])
                                </div>
                            @endforeach
                        </div>
                    @elseif(!empty($dto->content))
                        @foreach($dto->content as $note)
                            <div class="text-body py-80">{!! $note['text'] ?? '' !!}</div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
