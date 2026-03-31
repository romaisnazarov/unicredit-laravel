<div class="history-item">
    <p class="text-hero history-item__year">{!! $title !!}</p><img class="history-item__icon" src="{{$logo?->url()}}" alt="" loading="lazy" decoding="async" />
    <div class="text-body history-item__text">{!! $description !!}</div>
</div>
@isset($picture)
<x-picture image-class="card-guide__image" :attachments="$picture"/>
@endisset
