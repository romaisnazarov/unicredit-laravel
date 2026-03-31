<div class="card-double-image mb-40">
    <div class="card-double-image__card-left">
        @if(!empty($left['title']))
            <p class="text-body mb-15 card-double-image__text-before">{{ $left['title'] }}</p>
        @endif
        <x-picture image-class="card-double-image__image" :attachments="$left['picture']"/>
    </div>
    <div class="card-double-image__card-right">
        @if(!empty($right['title']))
            <p class="text-body mb-15 card-double-image__text-before">{{ $right['title'] }}</p>
        @endif
        <x-picture image-class="card-double-image__image" :attachments="$right['picture']"/>
    </div>
</div>