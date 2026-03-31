<div class="card-double-image">
    @foreach($block['data']['images'] as $imageGroup)
        <div class="card-double-image__card-left">
            <x-picture image-class="card-double-image__image" :attachments="$imageGroup"/>
        </div>
    @endforeach
</div>

