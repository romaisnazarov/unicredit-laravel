<div class="card-annual-report__description mb-40 mb-20@xs">
    <x-picture image-class="card-annual-report__image" :attachments="$picture"/>
    <div class="card-annual-report__wrapper-text">
        @foreach($items as $item)
            <p @class([
                "text-subtitle" => $item['format'] === 'title',
                "text-body" => $item['format'] === 'text',
                "mb-10" => $item['format'] === 'title' && !$loop->last,
                "mb-20" => $item['format'] === 'text' && !$loop->last
            ])>{!! $item['text'] !!}</p>
        @endforeach
    </div>
</div>
