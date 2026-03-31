@if($picture->isNotEmpty())
    <x-picture class="card-feature__picture" image-class="card-feature__image" :attachments="$picture" ></x-picture>
@else
    <div class="card-feature__left-top">
        <h3 class="section-headline">{!! $title !!}</h3>
    </div>
@endif
