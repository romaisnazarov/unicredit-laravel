@php
    /**
     * @var \Tech\Various\Content\Views\Dto\ApprecriationDto $dto
     * */
@endphp

<section @class(["details", $dto->settings->sectionClasses()]) id="{{ hash('adler32', $dto->id) }}">
    <div class="container">
        <div class="card-detail">
            <div class="row rg-20">
                <div class="col-4 col-3@xs">
                    <div class="card-detail__left">
                        <h3 class="m-10@xs">{!! $dto?->title !!} </h3>
                    </div>
                </div>
                @foreach($dto->items as $item)
                    <div class="col-4 col-3@xs">
                        <div class="card-simple p-25 p-15@xs bg-primary-k1">
                            <p class="text-title mb-10">{!! $item['title'] !!}</p>
                            <p class="text-body">{!! $item['text'] !!}</p>
                            @isset($item['sub_text'])
                                <h3 class="primary-t2 mt-auto">{!! $item['sub_text'] !!}</h3>
                            @endisset
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
